<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\Recipe;
use App\Models\Restock;
use App\Models\RestockItem;
use App\Models\StockAdjustment;
use App\Models\StockItem;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminInventoryController extends Controller
{
    public function __construct(
        protected StockService $stockService
    ) {}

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

        $agg = StockItem::selectRaw("COUNT(*) as all_cnt, SUM(CASE WHEN type = 'bahan' THEN 1 ELSE 0 END) as bahan_cnt, SUM(CASE WHEN type = 'kemasan' THEN 1 ELSE 0 END) as kemasan_cnt, SUM(CASE WHEN type = 'jadi' THEN 1 ELSE 0 END) as jadi_cnt, SUM(CASE WHEN is_active = 1 AND current_stock <= min_stock THEN 1 ELSE 0 END) as low_cnt")->first();
        $counts = [
            'all' => (int) ($agg->all_cnt ?? 0),
            'bahan' => (int) ($agg->bahan_cnt ?? 0),
            'kemasan' => (int) ($agg->kemasan_cnt ?? 0),
            'jadi' => (int) ($agg->jadi_cnt ?? 0),
            'low' => (int) ($agg->low_cnt ?? 0),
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

    // -------------------------------------------------------------------------
    // FR-D11: Restock Pembelian & Konversi Satuan
    // -------------------------------------------------------------------------

    public function restocks(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $dateFrom = (string) $request->query('date_from', '');
        $dateTo = (string) $request->query('date_to', '');

        $query = Restock::query()
            ->with(['creator', 'items.stockItem'])
            ->withCount('items')
            ->latest('restock_date')
            ->latest('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('supplier_note', 'like', "%{$search}%");
            });
        }

        if ($dateFrom !== '') {
            $query->whereDate('restock_date', '>=', $dateFrom);
        }

        if ($dateTo !== '') {
            $query->whereDate('restock_date', '<=', $dateTo);
        }

        $restocks = $query->paginate(10)->withQueryString();

        $stockItems = StockItem::where('is_active', true)
            ->orderBy('type')
            ->orderBy('name')
            ->get(['id', 'name', 'type', 'unit', 'current_stock', 'last_purchase_cost']);

        $totalSpentMonth = (int) Restock::where('restock_date', '>=', now()->startOfMonth())->sum('total_cost');

        return view('admin.restocks', compact('restocks', 'stockItems', 'search', 'dateFrom', 'dateTo', 'totalSpentMonth'));
    }

    public function storeRestock(Request $request)
    {
        $validated = $request->validate([
            'restock_date' => ['required', 'date'],
            'supplier_note' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.stock_item_id' => ['required', Rule::exists('stock_items', 'id')->whereNull('deleted_at')],
            'items.*.purchase_unit' => ['required', 'string', 'max:30'],
            'items.*.purchase_qty' => ['required', 'numeric', 'gt:0', 'max:999999'],
            'items.*.conversion_factor' => ['required', 'numeric', 'gt:0', 'max:999999'],
            'items.*.subtotal_cost' => ['required', 'integer', 'min:0', 'max:1000000000'],
        ], [
            'restock_date.required' => 'Tanggal restock wajib diisi.',
            'items.required' => 'Minimal 1 baris item pembelian wajib ditambahkan.',
            'items.*.stock_item_id.required' => 'Item stok pada setiap baris wajib dipilih.',
            'items.*.purchase_unit.required' => 'Satuan beli wajib diisi.',
            'items.*.purchase_qty.gt' => 'Jumlah beli harus lebih dari 0.',
            'items.*.conversion_factor.gt' => 'Faktor konversi harus lebih dari 0.',
            'items.*.subtotal_cost.required' => 'Total harga beli baris wajib diisi.',
        ]);

        $restock = DB::transaction(function () use ($validated) {
            $prefix = 'RST-' . now()->format('ymd') . '-';
            $lastRestock = Restock::where('code', 'like', "{$prefix}%")->orderByDesc('id')->lockForUpdate()->first();
            $nextSeq = 1;
            if ($lastRestock && str_contains($lastRestock->code, '-')) {
                $parts = explode('-', $lastRestock->code);
                $nextSeq = ((int) end($parts)) + 1;
            }
            $code = $prefix . str_pad((string) $nextSeq, 2, '0', STR_PAD_LEFT);

            $totalCost = 0;
            $preparedItems = [];

            foreach ($validated['items'] as $row) {
                $qtyInBase = round((float) $row['purchase_qty'] * (float) $row['conversion_factor'], 2);
                $subtotalCost = (int) $row['subtotal_cost'];
                $unitCost = $qtyInBase > 0 ? (int) round($subtotalCost / $qtyInBase) : 0;
                $totalCost += $subtotalCost;

                $preparedItems[] = [
                    'stock_item_id' => (int) $row['stock_item_id'],
                    'purchase_unit' => trim($row['purchase_unit']),
                    'purchase_qty' => (float) $row['purchase_qty'],
                    'conversion_factor' => (float) $row['conversion_factor'],
                    'qty_in_base_unit' => $qtyInBase,
                    'unit_cost' => $unitCost,
                    'subtotal_cost' => $subtotalCost,
                ];
            }

            $restock = Restock::create([
                'code' => $code,
                'restock_date' => $validated['restock_date'],
                'supplier_note' => $validated['supplier_note'] ?? null,
                'total_cost' => $totalCost,
                'created_by' => auth()->id(),
            ]);

            foreach ($preparedItems as $itemData) {
                $restock->items()->create($itemData);
            }

            $this->stockService->addFromRestock($restock);

            return $restock;
        });

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'create_restock',
            'subject_type' => Restock::class,
            'subject_id' => $restock->id,
            'meta' => ['code' => $restock->code, 'total_cost' => $restock->total_cost, 'item_count' => $restock->items()->count()],
        ]);

        return redirect()->route('admin.restocks')->with('success', "Restock {$restock->code} berhasil dicatat dan stok telah diperbarui.");
    }

    // -------------------------------------------------------------------------
    // FR-D12: Stock Opname / Penyesuaian Fisik
    // -------------------------------------------------------------------------

    public function opname(Request $request)
    {
        $stockItemId = $request->query('stock_item_id', 'all');
        $search = trim((string) $request->query('search', ''));

        $query = StockAdjustment::query()
            ->with(['stockItem', 'creator'])
            ->latest('id');

        if ($stockItemId !== 'all' && is_numeric($stockItemId)) {
            $query->where('stock_item_id', (int) $stockItemId);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('reason', 'like', "%{$search}%")
                  ->orWhereHas('stockItem', fn ($sq) => $sq->where('name', 'like', "%{$search}%"));
            });
        }

        $adjustments = $query->paginate(10)->withQueryString();

        $stockItems = StockItem::where('is_active', true)
            ->orderBy('type')
            ->orderBy('name')
            ->get(['id', 'name', 'type', 'unit', 'current_stock']);

        return view('admin.opname', compact('adjustments', 'stockItems', 'stockItemId', 'search'));
    }

    public function storeOpname(Request $request)
    {
        $validated = $request->validate([
            'stock_item_id' => ['required', Rule::exists('stock_items', 'id')->whereNull('deleted_at')],
            'physical_qty' => ['required', 'numeric', 'min:0', 'max:9999999'],
            'reason' => ['required', 'string', 'max:300'],
        ], [
            'stock_item_id.required' => 'Item stok wajib dipilih.',
            'physical_qty.required' => 'Jumlah stok fisik wajib diisi.',
            'reason.required' => 'Alasan penyesuaian opname wajib diisi.',
        ]);

        $adjustment = DB::transaction(function () use ($validated) {
            $lockedItem = StockItem::where('id', $validated['stock_item_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $systemQty = (float) $lockedItem->current_stock;
            $physicalQty = (float) $validated['physical_qty'];
            $diffQty = round($physicalQty - $systemQty, 2);

            $adjustment = StockAdjustment::create([
                'stock_item_id' => $lockedItem->id,
                'system_qty' => $systemQty,
                'physical_qty' => $physicalQty,
                'diff_qty' => $diffQty,
                'reason' => trim($validated['reason']),
                'created_by' => auth()->id(),
            ]);

            $this->stockService->adjustFromOpname($adjustment);

            return $adjustment;
        });

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'stock_opname',
            'subject_type' => StockAdjustment::class,
            'subject_id' => $adjustment->id,
            'meta' => [
                'stock_item_id' => $adjustment->stock_item_id,
                'system_qty' => $adjustment->system_qty,
                'physical_qty' => $adjustment->physical_qty,
                'diff_qty' => $adjustment->diff_qty,
            ],
        ]);

        return redirect()->route('admin.opname')->with('success', 'Penyesuaian Stock Opname berhasil disimpan dan tercatat di jurnal mutasi.');
    }

    // -------------------------------------------------------------------------
    // FR-D17: Jurnal Mutasi Stok (Append-Only)
    // -------------------------------------------------------------------------

    public function stockMovements(Request $request)
    {
        $direction = $request->query('direction', 'all');
        $sourceType = $request->query('source_type', 'all');
        $stockItemId = $request->query('stock_item_id', 'all');
        $dateFrom = (string) $request->query('date_from', '');
        $dateTo = (string) $request->query('date_to', '');

        $query = StockMovement::query()
            ->with(['stockItem', 'creator'])
            ->latest('occurred_at')
            ->latest('id');

        if (in_array($direction, ['IN', 'OUT'], true)) {
            $query->where('direction', $direction);
        }

        if (in_array($sourceType, ['restock', 'order', 'adjustment', 'void'], true)) {
            $query->where('source_type', $sourceType);
        }

        if ($stockItemId !== 'all' && is_numeric($stockItemId)) {
            $query->where('stock_item_id', (int) $stockItemId);
        }

        if ($dateFrom !== '') {
            $query->whereDate('occurred_at', '>=', $dateFrom);
        }

        if ($dateTo !== '') {
            $query->whereDate('occurred_at', '<=', $dateTo);
        }

        $movements = $query->paginate(10)->withQueryString();

        $stockItems = StockItem::withTrashed()
            ->orderBy('name')
            ->get(['id', 'name', 'unit']);

        $agg = StockMovement::selectRaw("COUNT(*) as all_cnt, SUM(CASE WHEN direction = 'IN' THEN 1 ELSE 0 END) as in_cnt, SUM(CASE WHEN direction = 'OUT' THEN 1 ELSE 0 END) as out_cnt")->first();
        $counts = [
            'all' => (int) ($agg->all_cnt ?? 0),
            'in' => (int) ($agg->in_cnt ?? 0),
            'out' => (int) ($agg->out_cnt ?? 0),
        ];

        return view('admin.stock-movements', compact(
            'movements',
            'stockItems',
            'direction',
            'sourceType',
            'stockItemId',
            'dateFrom',
            'dateTo',
            'counts'
        ));
    }
}
