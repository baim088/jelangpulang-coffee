<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Recipe;
use App\Models\StockItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminCatalogController extends Controller
{
    private function uniqueSlug(string $modelClass, string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'item';
        $slug = $base;
        $counter = 2;

        while (
            $modelClass::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    // -------------------------------------------------------------------------
    // FR-D04: Kategori Menu
    // -------------------------------------------------------------------------

    public function categories(Request $request)
    {
        $status = $request->query('status', 'all');
        $search = trim((string) $request->query('search', ''));

        $query = Category::query()->withCount('products')->orderBy('sort_order')->orderBy('name');

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $categories = $query->paginate(10)->withQueryString();

        $agg = Category::selectRaw('COUNT(*) as all_cnt, SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_cnt')->first();
        $allCnt = (int) ($agg->all_cnt ?? 0);
        $activeCnt = (int) ($agg->active_cnt ?? 0);
        $counts = [
            'all' => $allCnt,
            'active' => $activeCnt,
            'inactive' => $allCnt - $activeCnt,
        ];

        return view('admin.categories', compact('categories', 'status', 'search', 'counts'));
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'sort_order.required' => 'Urutan tampil wajib diisi.',
        ]);

        $category = Category::create([
            'name' => trim($validated['name']),
            'slug' => $this->uniqueSlug(Category::class, $validated['name']),
            'sort_order' => (int) $validated['sort_order'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'create_category',
            'subject_type' => Category::class,
            'subject_id' => $category->id,
            'meta' => ['name' => $category->name],
        ]);

        return redirect()->route('admin.categories')->with('success', "Kategori {$category->name} berhasil ditambahkan.");
    }

    public function updateCategory(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'sort_order.required' => 'Urutan tampil wajib diisi.',
        ]);

        $category->update([
            'name' => trim($validated['name']),
            'slug' => $this->uniqueSlug(Category::class, $validated['name'], $category->id),
            'sort_order' => (int) $validated['sort_order'],
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update_category',
            'subject_type' => Category::class,
            'subject_id' => $category->id,
            'meta' => ['name' => $category->name],
        ]);

        return redirect()->route('admin.categories')->with('success', "Kategori {$category->name} berhasil diperbarui.");
    }

    public function toggleCategoryStatus(Category $category)
    {
        $category->update(['is_active' => !$category->is_active]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'toggle_category_status',
            'subject_type' => Category::class,
            'subject_id' => $category->id,
            'meta' => ['is_active' => $category->is_active],
        ]);

        $label = $category->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.categories')->with('success', "Kategori {$category->name} berhasil {$label}.");
    }

    public function destroyCategory(Category $category)
    {
        if ($category->products()->exists()) {
            return redirect()->route('admin.categories')->with('error', "Kategori {$category->name} tidak dapat dihapus karena masih memiliki produk.");
        }

        $name = $category->name;
        $id = $category->id;
        $category->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete_category',
            'subject_type' => Category::class,
            'subject_id' => $id,
            'meta' => ['name' => $name],
        ]);

        return redirect()->route('admin.categories')->with('success', "Kategori {$name} berhasil dihapus.");
    }

    // -------------------------------------------------------------------------
    // FR-D05, FR-D08: Produk / Menu
    // -------------------------------------------------------------------------

    public function products(Request $request)
    {
        $categoryFilter = $request->query('category', 'all');
        $typeFilter = $request->query('type', 'all');
        $statusFilter = $request->query('status', 'all');
        $search = trim((string) $request->query('search', ''));

        $query = Product::query()
            ->with(['category', 'stockItem', 'recipes.stockItem', 'addOns'])
            ->withCount('recipes')
            ->orderBy('category_id')
            ->orderBy('name');

        if ($categoryFilter !== 'all' && is_numeric($categoryFilter)) {
            $query->where('category_id', (int) $categoryFilter);
        }

        if (in_array($typeFilter, ['racikan', 'jadi'], true)) {
            $query->where('type', $typeFilter);
        }

        if ($statusFilter === 'active') {
            $query->where('is_active', true);
        } elseif ($statusFilter === 'inactive') {
            $query->where('is_active', false);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $query->paginate(10)->withQueryString();

        $categories = Category::orderBy('sort_order')->orderBy('name')->get();
        $jadiStockItems = StockItem::where('type', 'jadi')->where('is_active', true)->orderBy('name')->get();
        $addonProducts = Product::whereHas('category', fn ($q) => $q->where('slug', 'tambahan'))
            ->orderBy('name')
            ->get();

        $agg = Product::selectRaw("COUNT(*) as all_cnt, SUM(CASE WHEN type = 'racikan' THEN 1 ELSE 0 END) as racikan_cnt, SUM(CASE WHEN type = 'jadi' THEN 1 ELSE 0 END) as jadi_cnt, SUM(CASE WHEN is_featured = 1 THEN 1 ELSE 0 END) as featured_cnt")->first();
        $counts = [
            'all' => (int) ($agg->all_cnt ?? 0),
            'racikan' => (int) ($agg->racikan_cnt ?? 0),
            'jadi' => (int) ($agg->jadi_cnt ?? 0),
            'featured' => (int) ($agg->featured_cnt ?? 0),
        ];

        return view('admin.products', compact(
            'products',
            'categories',
            'jadiStockItems',
            'addonProducts',
            'categoryFilter',
            'typeFilter',
            'statusFilter',
            'search',
            'counts'
        ));
    }

    public function storeProduct(Request $request)
    {
        $validated = $this->validateProduct($request);

        $wantActive = $request->boolean('is_active');
        if ($validated['type'] === 'racikan' && $wantActive) {
            return redirect()->back()
                ->withInput($request->except('photo') + ['_admin_product_form' => 'create'])
                ->withErrors(['is_active' => 'Produk racikan baru belum memiliki resep (BoM). Simpan sebagai nonaktif terlebih dahulu, lalu isi resep sebelum mengaktifkan.']);
        }

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $stored = $request->file('photo')->store('products', 'public');
            $photoPath = 'storage/' . $stored;
        }

        $hasHot = $validated['type'] === 'racikan' && $request->boolean('has_hot');
        $hasIce = $validated['type'] === 'racikan' && $request->boolean('has_ice');

        $product = Product::create([
            'category_id' => $validated['category_id'],
            'stock_item_id' => $validated['type'] === 'jadi' ? $validated['stock_item_id'] : null,
            'name' => trim($validated['name']),
            'slug' => $this->uniqueSlug(Product::class, $validated['name']),
            'description' => $validated['description'] ?? null,
            'photo' => $photoPath,
            'price' => (int) $validated['price'],
            'type' => $validated['type'],
            'has_hot' => $hasHot,
            'has_ice' => $hasIce,
            'ice_price_delta' => $hasIce ? (int) ($validated['ice_price_delta'] ?? 0) : 0,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $validated['type'] === 'jadi' ? $wantActive : false,
        ]);

        if ($validated['type'] === 'racikan') {
            $product->addOns()->sync($validated['add_ons'] ?? []);
        }

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'create_product',
            'subject_type' => Product::class,
            'subject_id' => $product->id,
            'meta' => ['name' => $product->name, 'type' => $product->type],
        ]);

        if ($product->isRacikan()) {
            return redirect()->route('admin.products.recipes', $product)
                ->with('success', "Produk {$product->name} disimpan sebagai nonaktif. Silakan lengkapi resep (BoM) lalu aktifkan menu.");
        }

        return redirect()->route('admin.products')->with('success', "Produk {$product->name} berhasil ditambahkan.");
    }

    public function updateProduct(Request $request, Product $product)
    {
        $validated = $this->validateProduct($request, $product->id);

        $wantActive = $request->boolean('is_active');
        if ($validated['type'] === 'racikan' && $wantActive && !$product->recipes()->exists()) {
            return redirect()->back()
                ->withInput($request->except('photo') + ['_admin_product_form' => 'edit', '_edit_action' => route('admin.products.update', $product)])
                ->withErrors(['is_active' => 'Produk racikan tanpa resep (BoM) tidak dapat diaktifkan. Lengkapi resep terlebih dahulu.']);
        }

        $photoPath = $product->photo;
        if ($request->hasFile('photo')) {
            if ($photoPath && str_starts_with($photoPath, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $photoPath));
            }
            $stored = $request->file('photo')->store('products', 'public');
            $photoPath = 'storage/' . $stored;
        }

        $hasHot = $validated['type'] === 'racikan' && $request->boolean('has_hot');
        $hasIce = $validated['type'] === 'racikan' && $request->boolean('has_ice');

        $product->update([
            'category_id' => $validated['category_id'],
            'stock_item_id' => $validated['type'] === 'jadi' ? $validated['stock_item_id'] : null,
            'name' => trim($validated['name']),
            'slug' => $this->uniqueSlug(Product::class, $validated['name'], $product->id),
            'description' => $validated['description'] ?? null,
            'photo' => $photoPath,
            'price' => (int) $validated['price'],
            'type' => $validated['type'],
            'has_hot' => $hasHot,
            'has_ice' => $hasIce,
            'ice_price_delta' => $hasIce ? (int) ($validated['ice_price_delta'] ?? 0) : 0,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $wantActive,
        ]);

        $product->addOns()->sync($validated['type'] === 'racikan' ? ($validated['add_ons'] ?? []) : []);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update_product',
            'subject_type' => Product::class,
            'subject_id' => $product->id,
            'meta' => ['name' => $product->name, 'price' => $product->price, 'is_active' => $product->is_active],
        ]);

        return redirect()->route('admin.products')->with('success', "Produk {$product->name} berhasil diperbarui.");
    }

    public function toggleProductStatus(Product $product)
    {
        if (!$product->is_active && $product->isRacikan() && !$product->recipes()->exists()) {
            return redirect()->back()->with('error', "Produk racikan {$product->name} belum memiliki resep (BoM), sehingga belum dapat diaktifkan.");
        }

        $product->update(['is_active' => !$product->is_active]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'toggle_product_status',
            'subject_type' => Product::class,
            'subject_id' => $product->id,
            'meta' => ['is_active' => $product->is_active],
        ]);

        $label = $product->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->back()->with('success', "Produk {$product->name} berhasil {$label}.");
    }

    public function destroyProduct(Product $product)
    {
        $usedInActiveOrder = OrderItem::where('product_id', $product->id)
            ->whereHas('order', fn ($q) => $q->whereIn('status', ['menunggu_verifikasi', 'diproses']))
            ->exists();

        if ($usedInActiveOrder) {
            return redirect()->route('admin.products')
                ->with('error', "Produk {$product->name} tidak dapat dihapus karena masih ada di pesanan aktif. Nonaktifkan saja agar tidak bisa dipesan lagi.");
        }

        $name = $product->name;
        $id = $product->id;
        DB::transaction(function () use ($product, $id) {
            DB::table('product_add_ons')->where('add_on_id', $id)->delete();
            $product->delete();
        });

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete_product',
            'subject_type' => Product::class,
            'subject_id' => $id,
            'meta' => ['name' => $name],
        ]);

        return redirect()->route('admin.products')->with('success', "Produk {$name} berhasil dihapus.");
    }

    private function validateProduct(Request $request, ?int $ignoreId = null): array
    {
        $type = $request->input('type', 'racikan');

        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'category_id' => ['required', Rule::exists('categories', 'id')->whereNull('deleted_at')],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['required', 'integer', 'min:0', 'max:10000000'],
            'type' => ['required', Rule::in(['racikan', 'jadi'])],
            'ice_price_delta' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'stock_item_id' => [
                Rule::requiredIf($type === 'jadi'),
                'nullable',
                Rule::exists('stock_items', 'id')->where('type', 'jadi')->whereNull('deleted_at'),
            ],
            'add_ons' => ['nullable', 'array'],
            'add_ons.*' => [Rule::exists('products', 'id')->whereNull('deleted_at')],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];

        $messages = [
            'name.required' => 'Nama produk wajib diisi.',
            'category_id.required' => 'Kategori menu wajib dipilih.',
            'price.required' => 'Harga jual wajib diisi.',
            'price.integer' => 'Harga jual harus berupa angka bulat Rupiah.',
            'stock_item_id.required' => 'Produk jadi wajib ditautkan ke item stok bertipe Produk Jadi.',
            'stock_item_id.exists' => 'Item stok yang dipilih tidak valid atau bukan bertipe Produk Jadi.',
            'photo.image' => 'Foto menu harus berupa gambar.',
            'photo.max' => 'Ukuran foto menu maksimal 2 MB.',
        ];

        $validator = validator($request->all(), $rules, $messages);
        if ($validator->fails()) {
            $bagKey = $ignoreId ? 'edit' : 'create';
            $extra = $ignoreId
                ? ['_admin_product_form' => $bagKey, '_edit_action' => route('admin.products.update', $ignoreId)]
                : ['_admin_product_form' => $bagKey];

            redirect()->back()
                ->withInput($request->except('photo') + $extra)
                ->withErrors($validator)
                ->throwResponse();
        }

        return $validator->validated();
    }

    // -------------------------------------------------------------------------
    // FR-D10, FR-D13: Pemetaan Resep (BoM) & Estimasi HPP / Margin
    // -------------------------------------------------------------------------

    public function recipes(Product $product)
    {
        $product->load(['category', 'stockItem', 'recipes.stockItem', 'recipes.replacedStockItem']);

        $stockItems = StockItem::whereIn('type', ['bahan', 'kemasan'])
            ->where('is_active', true)
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        $marginSummary = $this->calculateMarginSummary($product);
        $isAddonCategory = $product->category?->slug === 'tambahan';

        return view('admin.product-recipes', compact('product', 'stockItems', 'marginSummary', 'isAddonCategory'));
    }

    public function storeRecipe(Request $request, Product $product)
    {
        if (!$product->isRacikan()) {
            return redirect()->route('admin.products.recipes', $product)
                ->with('error', 'Produk bertipe Produk Jadi memotong stok 1:1 tanpa resep.');
        }

        $validated = $request->validate([
            'stock_item_id' => ['required', Rule::exists('stock_items', 'id')->whereNull('deleted_at')],
            'variant' => ['required', Rule::in(['all', 'hot', 'ice'])],
            'qty_per_portion' => ['required', 'numeric', 'gt:0', 'max:99999'],
            'replaces_stock_item_id' => ['nullable', 'different:stock_item_id', Rule::exists('stock_items', 'id')->whereNull('deleted_at')],
        ], [
            'stock_item_id.required' => 'Bahan baku atau kemasan wajib dipilih.',
            'qty_per_portion.required' => 'Takaran per porsi wajib diisi.',
            'qty_per_portion.gt' => 'Takaran per porsi harus lebih dari 0.',
            'replaces_stock_item_id.different' => 'Bahan pengganti tidak boleh sama dengan bahan utama.',
        ]);

        $duplicate = Recipe::where('product_id', $product->id)
            ->where('stock_item_id', $validated['stock_item_id'])
            ->where('variant', $validated['variant'])
            ->exists();

        if ($duplicate) {
            return redirect()->back()
                ->withInput($request->all() + ['_admin_recipe_form' => 'create'])
                ->withErrors(['stock_item_id' => 'Bahan dengan varian yang sama sudah ada pada resep produk ini. Silakan ubah takaran baris yang ada.']);
        }

        $recipe = Recipe::create([
            'product_id' => $product->id,
            'stock_item_id' => $validated['stock_item_id'],
            'variant' => $validated['variant'],
            'qty_per_portion' => (float) $validated['qty_per_portion'],
            'replaces_stock_item_id' => $validated['replaces_stock_item_id'] ?? null,
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'create_recipe_item',
            'subject_type' => Product::class,
            'subject_id' => $product->id,
            'meta' => [
                'recipe_id' => $recipe->id,
                'stock_item_id' => $recipe->stock_item_id,
                'variant' => $recipe->variant,
                'qty' => $recipe->qty_per_portion,
            ],
        ]);

        return redirect()->route('admin.products.recipes', $product)->with('success', 'Bahan resep berhasil ditambahkan.');
    }

    public function updateRecipe(Request $request, Product $product, Recipe $recipe)
    {
        if ($recipe->product_id !== $product->id) {
            abort(404);
        }

        $validated = $request->validate([
            'stock_item_id' => ['required', Rule::exists('stock_items', 'id')->whereNull('deleted_at')],
            'variant' => ['required', Rule::in(['all', 'hot', 'ice'])],
            'qty_per_portion' => ['required', 'numeric', 'gt:0', 'max:99999'],
            'replaces_stock_item_id' => ['nullable', 'different:stock_item_id', Rule::exists('stock_items', 'id')->whereNull('deleted_at')],
        ], [
            'qty_per_portion.gt' => 'Takaran per porsi harus lebih dari 0.',
            'replaces_stock_item_id.different' => 'Bahan pengganti tidak boleh sama dengan bahan utama.',
        ]);

        $duplicate = Recipe::where('product_id', $product->id)
            ->where('stock_item_id', $validated['stock_item_id'])
            ->where('variant', $validated['variant'])
            ->where('id', '!=', $recipe->id)
            ->exists();

        if ($duplicate) {
            return redirect()->back()
                ->withInput($request->all() + ['_admin_recipe_form' => 'edit', '_edit_action' => route('admin.products.recipes.update', [$product, $recipe])])
                ->withErrors(['stock_item_id' => 'Kombinasi bahan dan varian sudah ada pada baris resep lain.']);
        }

        $recipe->update([
            'stock_item_id' => $validated['stock_item_id'],
            'variant' => $validated['variant'],
            'qty_per_portion' => (float) $validated['qty_per_portion'],
            'replaces_stock_item_id' => $validated['replaces_stock_item_id'] ?? null,
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update_recipe_item',
            'subject_type' => Product::class,
            'subject_id' => $product->id,
            'meta' => [
                'recipe_id' => $recipe->id,
                'stock_item_id' => $recipe->stock_item_id,
                'variant' => $recipe->variant,
                'qty' => $recipe->qty_per_portion,
            ],
        ]);

        return redirect()->route('admin.products.recipes', $product)->with('success', 'Takaran resep berhasil diperbarui.');
    }

    public function destroyRecipe(Product $product, Recipe $recipe)
    {
        if ($recipe->product_id !== $product->id) {
            abort(404);
        }

        $recipeId = $recipe->id;
        $recipe->delete();

        $deactivated = false;
        if ($product->isRacikan() && $product->is_active && !$product->recipes()->exists()) {
            $product->update(['is_active' => false]);
            $deactivated = true;
        }

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete_recipe_item',
            'subject_type' => Product::class,
            'subject_id' => $product->id,
            'meta' => ['recipe_id' => $recipeId, 'auto_deactivated' => $deactivated],
        ]);

        $msg = $deactivated
            ? 'Baris resep terakhir dihapus; produk otomatis dinonaktifkan sampai resep diisi kembali.'
            : 'Bahan resep berhasil dihapus.';

        return redirect()->route('admin.products.recipes', $product)->with('success', $msg);
    }

    /**
     * FR-D13: Hitung estimasi HPP dari harga beli terakhir & margin kotor per varian.
     */
    private function calculateMarginSummary(Product $product): array
    {
        $buildRow = function (string $label, int $sellingPrice, float $cost): array {
            $hpp = (int) round($cost);
            $profit = $sellingPrice - $hpp;
            $marginPercent = $sellingPrice > 0 ? round(($profit / $sellingPrice) * 100, 1) : 0.0;

            return [
                'label' => $label,
                'selling_price' => $sellingPrice,
                'hpp' => $hpp,
                'gross_profit' => $profit,
                'margin_percent' => $marginPercent,
            ];
        };

        if (!$product->isRacikan()) {
            $cost = (float) ($product->stockItem?->last_purchase_cost ?? 0);

            return [$buildRow('Produk Jadi (1:1)', (int) $product->price, $cost)];
        }

        $sumVariant = function (array $variants) use ($product): float {
            return (float) $product->recipes
                ->whereIn('variant', $variants)
                ->sum(fn ($r) => $r->qty_per_portion * ($r->stockItem?->last_purchase_cost ?? 0));
        };

        $rows = [];
        if ($product->has_hot) {
            $rows[] = $buildRow('Varian Hot', (int) $product->price, $sumVariant(['hot', 'all']));
        }
        if ($product->has_ice) {
            $icePrice = (int) $product->price + (int) $product->ice_price_delta;
            $rows[] = $buildRow('Varian Ice', $icePrice, $sumVariant(['ice', 'all']));
        }
        if (empty($rows)) {
            $rows[] = $buildRow('Standar (Semua Varian)', (int) $product->price, $sumVariant(['all', 'hot', 'ice']));
        }

        return $rows;
    }
}
