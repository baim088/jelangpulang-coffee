<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\Recipe;
use App\Models\StockItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminInventoryController extends Controller
{
    /**
     * FR-D09, FR-D08: Master Item Stok (Bahan Baku, Kemasan, Produk Jadi).
     */
    public function stockItems(Request $request)
    {
        $type = $request->query('type', 'all');
        $alert = $request->query('alert', 'all');
        $search = trim((string) $request->query('search', ''));

        $query = StockItem::query()->withCount('recipes')->orderBy('type')->orderBy('name');

        if (in_array($type, ['bahan', 'kemasan', 'jadi'], true)) {
            $query->where('type', $type);
        }

        if ($alert === 'low') {
            $query->where('is_active', true)->whereColumn('current_stock', '<=', 'min_stock');
        }

        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        $stockItems = $query->paginate(10)->withQueryString();

        $counts = [
            'all' => StockItem::count(),
            'bahan' => StockItem::where('type', 'bahan')->count(),
            'kemasan' => StockItem::where('type', 'kemasan')->count(),
            'jadi' => StockItem::where('type', 'jadi')->count(),
            'low' => StockItem::where('is_active', true)->whereColumn('current_stock', '<=', 'min_stock')->count(),
        ];

        return view('admin.stock-items', compact('stockItems', 'type', 'alert', 'search', 'counts'));
    }

    public function storeStockItem(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', Rule::in(['bahan', 'kemasan', 'jadi'])],
            'unit' => ['required', Rule::in(['gram', 'ml', 'pcs'])],
            'min_stock' => ['required', 'numeric', 'min:0', 'max:9999999'],
            'last_purchase_cost' => ['required', 'integer', 'min:0', 'max:100000000'],
            'initial_stock' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
        ], [
            'name.required' => 'Nama item stok wajib diisi.',
            'min_stock.required' => 'Batas stok minimum wajib diisi.',
            'last_purchase_cost.required' => 'Harga beli per satuan pakai wajib diisi.',
        ]);

        $initialStock = (float) ($validated['initial_stock'] ?? 0);

        $stockItem = DB::transaction(function () use ($validated, $request, $initialStock) {
            $item = StockItem::create([
                'name' => trim($validated['name']),
                'type' => $validated['type'],
                'unit' => $validated['unit'],
                'current_stock' => $initialStock,
                'min_stock' => (float) $validated['min_stock'],
                'last_purchase_cost' => (int) $validated['last_purchase_cost'],
                'is_active' => $request->boolean('is_active', true),
            ]);

            if ($initialStock > 0) {
                StockMovement::create([
                    'stock_item_id' => $item->id,
                    'direction' => 'IN',
                    'source_type' => 'restock',
                    'source_id' => null,
                    'qty' => $initialStock,
                    'balance_after' => $initialStock,
                    'occurred_at' => now(),
                    'created_by' => auth()->id(),
                ]);
            }

            return $item;
        });

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'create_stock_item',
            'subject_type' => StockItem::class,
            'subject_id' => $stockItem->id,
            'meta' => ['name' => $stockItem->name, 'type' => $stockItem->type, 'initial_stock' => $initialStock],
        ]);

        return redirect()->route('admin.stock_items')->with('success', "Item stok {$stockItem->name} berhasil ditambahkan.");
    }

    public function updateStockItem(Request $request, StockItem $stockItem)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', Rule::in(['bahan', 'kemasan', 'jadi'])],
            'unit' => ['required', Rule::in(['gram', 'ml', 'pcs'])],
            'min_stock' => ['required', 'numeric', 'min:0', 'max:9999999'],
            'last_purchase_cost' => ['required', 'integer', 'min:0', 'max:100000000'],
        ], [
            'name.required' => 'Nama item stok wajib diisi.',
            'min_stock.required' => 'Batas stok minimum wajib diisi.',
            'last_purchase_cost.required' => 'Harga beli per satuan pakai wajib diisi.',
        ]);

        // current_stock tidak boleh diedit langsung agar jurnal mutasi stok tetap konsisten (BR-09).
        $stockItem->update([
            'name' => trim($validated['name']),
            'type' => $validated['type'],
            'unit' => $validated['unit'],
            'min_stock' => (float) $validated['min_stock'],
            'last_purchase_cost' => (int) $validated['last_purchase_cost'],
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update_stock_item',
            'subject_type' => StockItem::class,
            'subject_id' => $stockItem->id,
            'meta' => ['name' => $stockItem->name, 'min_stock' => $stockItem->min_stock, 'cost' => $stockItem->last_purchase_cost],
        ]);

        return redirect()->route('admin.stock_items')->with('success', "Item stok {$stockItem->name} berhasil diperbarui.");
    }

    public function toggleStockItemStatus(StockItem $stockItem)
    {
        $stockItem->update(['is_active' => !$stockItem->is_active]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'toggle_stock_item_status',
            'subject_type' => StockItem::class,
            'subject_id' => $stockItem->id,
            'meta' => ['is_active' => $stockItem->is_active],
        ]);

        $label = $stockItem->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.stock_items')->with('success', "Item stok {$stockItem->name} berhasil {$label}.");
    }

    public function destroyStockItem(StockItem $stockItem)
    {
        $usedInRecipe = Recipe::where(function ($q) use ($stockItem) {
            $q->where('stock_item_id', $stockItem->id)
              ->orWhere('replaces_stock_item_id', $stockItem->id);
        })->whereHas('product')->exists();

        $usedInProduct = Product::where('stock_item_id', $stockItem->id)->exists();

        if ($usedInRecipe || $usedInProduct) {
            return redirect()->route('admin.stock_items')
                ->with('error', "Item stok {$stockItem->name} tidak dapat dihapus karena masih digunakan oleh produk atau resep aktif.");
        }

        $name = $stockItem->name;
        $id = $stockItem->id;
        $stockItem->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete_stock_item',
            'subject_type' => StockItem::class,
            'subject_id' => $id,
            'meta' => ['name' => $name],
        ]);

        return redirect()->route('admin.stock_items')->with('success', "Item stok {$name} berhasil dihapus.");
    }
}
