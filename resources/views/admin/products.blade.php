<x-admin-layout>
    <x-slot:title>Produk &amp; Resep - Admin JelangPulang</x-slot:title>

    <div x-data="{
            createModal: {{ old('_admin_product_form') === 'create' ? 'true' : 'false' }},
            editModal: {{ old('_admin_product_form') === 'edit' ? 'true' : 'false' }},
            deleteModal: false,
            createType: @js(old('_admin_product_form') === 'create' ? old('type', 'racikan') : 'racikan'),
            createHasIce: {{ old('_admin_product_form') === 'create' ? (old('has_ice') ? 'true' : 'false') : 'true' }},
            editAction: @js(old('_edit_action', '')),
            editName: @js(old('_admin_product_form') === 'edit' ? old('name', '') : ''),
            editCategoryId: @js(old('_admin_product_form') === 'edit' ? (int) old('category_id', 0) : 0),
            editDescription: @js(old('_admin_product_form') === 'edit' ? old('description', '') : ''),
            editPrice: @js(old('_admin_product_form') === 'edit' ? old('price', 0) : 0),
            editType: @js(old('_admin_product_form') === 'edit' ? old('type', 'racikan') : 'racikan'),
            editStockItemId: @js(old('_admin_product_form') === 'edit' ? old('stock_item_id', '') : ''),
            editHasHot: {{ old('_admin_product_form') === 'edit' ? (old('has_hot') ? 'true' : 'false') : 'true' }},
            editHasIce: {{ old('_admin_product_form') === 'edit' ? (old('has_ice') ? 'true' : 'false') : 'true' }},
            editIceDelta: @js(old('_admin_product_form') === 'edit' ? old('ice_price_delta', 0) : 0),
            editIsFeatured: {{ old('_admin_product_form') === 'edit' ? (old('is_featured') ? 'true' : 'false') : 'false' }},
            editIsActive: {{ old('_admin_product_form') === 'edit' ? (old('is_active') ? 'true' : 'false') : 'true' }},
            editAddons: @js(old('_admin_product_form') === 'edit' ? array_map('intval', old('add_ons', [])) : []),
            editRecipeCount: 0,
            deleteAction: '',
            deleteName: '',
            activeMenu: null,
            menuStyle: {},

            toggleMenu(id, el) {
                if (this.activeMenu === id) {
                    this.activeMenu = null;
                    return;
                }
                const rect = el.getBoundingClientRect();
                const flipUp = (window.innerHeight - rect.bottom) < 200 && rect.top > 200;
                const rightOffset = Math.max(8, window.innerWidth - rect.right);
                this.menuStyle = flipUp
                    ? { bottom: (window.innerHeight - rect.top + 6) + 'px', right: rightOffset + 'px' }
                    : { top: (rect.bottom + 6) + 'px', right: rightOffset + 'px' };
                this.activeMenu = id;
            },

            closeMenu() {
                this.activeMenu = null;
            },

            openEdit(actionUrl, product) {
                this.editAction = actionUrl;
                this.editName = product.name || '';
                this.editCategoryId = product.category_id || '';
                this.editDescription = product.description || '';
                this.editPrice = product.price ?? 0;
                this.editType = product.type || 'racikan';
                this.editStockItemId = product.stock_item_id ? String(product.stock_item_id) : '';
                this.editHasHot = !!product.has_hot;
                this.editHasIce = !!product.has_ice;
                this.editIceDelta = product.ice_price_delta ?? 0;
                this.editIsFeatured = !!product.is_featured;
                this.editIsActive = !!product.is_active;
                this.editAddons = product.addon_ids || [];
                this.editRecipeCount = product.recipes_count ?? 0;
                this.editModal = true;
            },

            toggleEditAddon(id) {
                if (this.editAddons.includes(id)) {
                    this.editAddons = this.editAddons.filter(item => item !== id);
                } else {
                    this.editAddons.push(id);
                }
            },

            openDelete(actionUrl, name) {
                this.deleteAction = actionUrl;
                this.deleteName = name;
                this.deleteModal = true;
            }
         }"
         @keydown.escape.window="createModal = false; editModal = false; deleteModal = false; closeMenu()"
         @scroll.window="closeMenu()"
         @resize.window="closeMenu()"
         class="flex flex-col gap-6">

        <div>
            <h1 class="font-heading text-2xl sm:text-3xl font-bold text-coffee-950 tracking-tight">Produk Menu &amp; Resep (BoM)</h1>
            <p class="text-sm text-ink-secondary mt-1">
                Kelola daftar menu kedai, harga varian, status menu unggulan, serta tautan resep BoM dan estimasi HPP per porsi.
            </p>
        </div>

        @if($errors->any() && old('_admin_product_form'))
            <div role="alert" class="p-4 rounded-card bg-danger text-surface text-xs space-y-1">
                <p class="font-semibold text-sm">Data produk belum valid</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-surface rounded-card border border-beige-200 shadow-card p-4 sm:p-5 flex flex-col gap-3.5">
            <div data-live-results="tabs" class="flex flex-wrap items-center gap-2">
                @foreach([
                    'all' => 'Semua (' . $counts['all'] . ')',
                    'racikan' => 'Racikan (' . $counts['racikan'] . ')',
                    'jadi' => 'Produk Jadi (' . $counts['jadi'] . ')',
                ] as $key => $label)
                    <a href="{{ route('admin.products', ['type' => $key, 'category' => $categoryFilter, 'status' => $statusFilter, 'search' => $search]) }}"
                       class="min-h-11 inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold transition-colors tabular-nums {{ $typeFilter === $key ? 'bg-coffee-800 text-surface' : 'bg-cream-100 text-ink-secondary hover:bg-beige-200 hover:text-coffee-950' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form action="{{ route('admin.products') }}" method="GET" data-live-search class="grid grid-cols-1 sm:grid-cols-12 gap-3 pt-3.5 border-t border-beige-200 items-center">
                <input type="hidden" name="type" value="{{ $typeFilter }}">
                <div class="sm:col-span-5 relative flex items-center">
                    <label for="products-search" class="sr-only">Cari nama atau deskripsi menu</label>
                    <svg class="w-4 h-4 absolute left-3.5 text-ink-secondary pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                    <input id="products-search" type="text" name="search" value="{{ $search }}"
                           placeholder="Cari nama menu atau deskripsi..."
                           class="w-full min-h-11 pl-10 pr-4 py-2.5 rounded-input bg-surface text-sm text-ink placeholder:text-ink-secondary border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                </div>

                <div class="sm:col-span-3">
                    <label for="products-cat-filter" class="sr-only">Filter kategori</label>
                    <select id="products-cat-filter" name="category"
                            class="w-full min-h-11 px-3 py-2.5 rounded-input bg-surface text-xs text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        <option value="all" {{ $categoryFilter === 'all' ? 'selected' : '' }}>Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ (string) $categoryFilter === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="products-status-filter" class="sr-only">Filter status</label>
                    <select id="products-status-filter" name="status"
                            class="w-full min-h-11 px-3 py-2.5 rounded-input bg-surface text-xs text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>Semua Status</option>
                        <option value="active" {{ $statusFilter === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ $statusFilter === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <div class="sm:col-span-2 flex items-center gap-2">
                    <button type="submit" class="flex-1 min-h-11 px-4 py-2.5 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 transition-colors">
                        Terapkan
                    </button>
                    <span data-live-results="reset" class="contents">
                        @if($search !== '' || $categoryFilter !== 'all' || $typeFilter !== 'all' || $statusFilter !== 'all')
                            <a href="{{ route('admin.products') }}" class="min-h-11 px-3 py-2.5 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950 hover:bg-beige-200 inline-flex items-center">
                                Reset
                            </a>
                        @endif
                    </span>
                </div>
            </form>
        </div>

        <div data-live-results="results" class="bg-surface rounded-card border border-beige-200 shadow-card overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-beige-200 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <h2 class="text-sm font-semibold text-coffee-950">Daftar Produk</h2>
                    <span class="px-2 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-[11px] font-medium text-ink-secondary tabular-nums">
                        {{ $products->total() }} menu
                    </span>
                </div>
                <button type="button"
                        @click="createModal = true"
                        class="min-h-11 px-4 py-2 rounded-full bg-coffee-800 text-surface hover:bg-coffee-950 transition-colors inline-flex items-center justify-center gap-2 text-xs font-semibold shrink-0">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14" />
                        <path d="M12 5v14" />
                    </svg>
                    <span>Tambah Produk</span>
                </button>
            </div>

            @if($products->isEmpty())
                <div class="p-10 text-center text-xs text-ink-secondary">
                    Tidak ada produk yang sesuai dengan filter saat ini.
                </div>
            @else
                <div class="overflow-x-auto" @scroll="closeMenu()">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-beige-200 bg-cream-100 text-ink-secondary font-semibold">
                            <tr>
                                <th class="pl-5 sm:pl-6 pr-3.5 py-3.5 whitespace-nowrap">Produk</th>
                                <th class="px-3.5 py-3.5 whitespace-nowrap">Kategori</th>
                                <th class="px-3.5 py-3.5 whitespace-nowrap">Tipe &amp; Varian</th>
                                <th class="px-3.5 py-3.5 text-right whitespace-nowrap">Harga Jual</th>
                                <th class="px-3.5 py-3.5 whitespace-nowrap">BoM / Estimasi HPP</th>
                                <th class="px-3.5 py-3.5 text-center whitespace-nowrap">Status</th>
                                <th class="pl-3.5 pr-5 sm:pr-6 py-3.5 text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-beige-200">
                            @foreach($products as $product)
                                @php
                                    $hppEstimate = null;
                                    if ($product->isRacikan() && $product->recipes_count > 0) {
                                        $variantSet = $product->has_ice ? ['ice', 'all'] : ($product->has_hot ? ['hot', 'all'] : ['all', 'hot', 'ice']);
                                        $hppEstimate = (int) round(
                                            $product->recipes
                                                ->whereIn('variant', $variantSet)
                                                ->sum(fn ($r) => $r->qty_per_portion * ($r->stockItem?->last_purchase_cost ?? 0))
                                        );
                                    } elseif (!$product->isRacikan() && $product->stockItem) {
                                        $hppEstimate = (int) $product->stockItem->last_purchase_cost;
                                    }
                                @endphp
                                <tr class="hover:bg-cream-100/60">
                                    <td class="pl-5 sm:pl-6 pr-3.5 py-3.5 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            @if($product->photo)
                                                <img src="{{ asset($product->photo) }}" alt="{{ $product->name }}" width="40" height="40" loading="lazy" decoding="async" class="w-10 h-10 rounded-lg object-cover border border-beige-200 shrink-0">
                                            @else
                                                <div class="w-10 h-10 rounded-lg bg-cream-100 border border-beige-200 flex items-center justify-center font-heading font-semibold text-coffee-800 shrink-0">
                                                    {{ strtoupper(substr($product->name, 0, 1)) }}
                                                </div>
                                            @endif
                                            <div>
                                                <div class="font-semibold text-ink flex items-center gap-1.5">
                                                    <span>{{ $product->name }}</span>
                                                    @if($product->is_featured)
                                                        <span class="px-2 py-0.5 rounded-full bg-warning/20 text-coffee-950 text-[10px] font-semibold">Unggulan</span>
                                                    @endif
                                                </div>
                                                <span class="text-[11px] text-ink-secondary">{{ $product->slug }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3.5 py-3.5 text-ink-secondary whitespace-nowrap">
                                        {{ $product->category?->name ?? '-' }}
                                    </td>
                                    <td class="px-3.5 py-3.5 whitespace-nowrap">
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold capitalize {{ $product->isRacikan() ? 'bg-beige-200 text-coffee-950' : 'bg-cream-100 border border-beige-200 text-ink-secondary' }}">
                                            {{ $product->isRacikan() ? 'Racikan' : 'Produk Jadi' }}
                                        </span>
                                        @if($product->isRacikan())
                                            <div class="text-[11px] text-ink-secondary mt-1">
                                                @if($product->has_hot && $product->has_ice)
                                                    Hot &amp; Ice
                                                @elseif($product->has_hot)
                                                    Hot saja
                                                @elseif($product->has_ice)
                                                    Ice saja
                                                @else
                                                    Standar
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-3.5 py-3.5 text-right font-semibold text-coffee-950 tabular-nums whitespace-nowrap">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                        @if($product->has_ice && $product->ice_price_delta > 0)
                                            <span class="block text-[11px] font-normal text-ink-secondary">+Rp {{ number_format($product->ice_price_delta, 0, ',', '.') }} Ice</span>
                                        @endif
                                    </td>
                                    <td class="px-3.5 py-3.5 whitespace-nowrap">
                                        @if($product->isRacikan())
                                            @if($product->recipes_count > 0)
                                                <a href="{{ route('admin.products.recipes', $product) }}" class="font-semibold text-coffee-800 hover:underline">
                                                    {{ $product->recipes_count }} bahan resep
                                                </a>
                                                @if($hppEstimate !== null)
                                                    <span class="block text-[11px] text-ink-secondary tabular-nums">HPP ~Rp {{ number_format($hppEstimate, 0, ',', '.') }}</span>
                                                @endif
                                            @else
                                                <a href="{{ route('admin.products.recipes', $product) }}" class="font-semibold text-danger hover:underline">
                                                    Belum ada resep
                                                </a>
                                            @endif
                                        @else
                                            <span class="text-ink">{{ $product->stockItem?->name ?? 'Belum ditautkan' }}</span>
                                            @if($hppEstimate !== null)
                                                <span class="block text-[11px] text-ink-secondary tabular-nums">HPP Rp {{ number_format($hppEstimate, 0, ',', '.') }}</span>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="px-3.5 py-3.5 text-center whitespace-nowrap">
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $product->is_active ? 'bg-success text-surface' : 'bg-danger text-surface' }}">
                                            {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="pl-3.5 pr-5 sm:pr-6 py-3.5 text-right whitespace-nowrap">
                                        <div class="inline-block text-left"
                                             @click.outside="if (activeMenu === {{ $product->id }}) closeMenu()">
                                            <button type="button"
                                                    @click="toggleMenu({{ $product->id }}, $event.currentTarget)"
                                                    :aria-expanded="(activeMenu === {{ $product->id }}).toString()"
                                                    aria-haspopup="true"
                                                    aria-label="Aksi untuk {{ $product->name }}"
                                                    class="w-11 h-11 rounded-input bg-cream-100 border border-beige-200 text-coffee-950 hover:bg-beige-200 inline-flex items-center justify-center transition-colors">
                                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <circle cx="12" cy="5" r="1" />
                                                    <circle cx="12" cy="12" r="1" />
                                                    <circle cx="12" cy="19" r="1" />
                                                </svg>
                                            </button>

                                            <div x-show="activeMenu === {{ $product->id }}"
                                                 x-cloak
                                                 x-transition.opacity.duration.100ms
                                                 :style="menuStyle"
                                                 role="menu"
                                                 class="fixed z-50 w-48 rounded-card bg-surface border border-beige-200 shadow-lg py-1 text-left text-xs">
                                                @if($product->isRacikan())
                                                    <a href="{{ route('admin.products.recipes', $product) }}"
                                                       role="menuitem"
                                                       class="w-full min-h-11 px-3.5 py-2 text-left text-coffee-800 hover:bg-cream-100 transition-colors font-semibold flex items-center gap-2">
                                                        Kelola Resep (BoM)
                                                    </a>
                                                @endif
                                                <button type="button"
                                                        role="menuitem"
                                                        @click="closeMenu(); openEdit('{{ route('admin.products.update', $product) }}', {{ \Illuminate\Support\Js::encode([
                                                            'name' => $product->name,
                                                            'category_id' => $product->category_id,
                                                            'description' => $product->description,
                                                            'price' => $product->price,
                                                            'type' => $product->type,
                                                            'stock_item_id' => $product->stock_item_id,
                                                            'has_hot' => $product->has_hot,
                                                            'has_ice' => $product->has_ice,
                                                            'ice_price_delta' => $product->ice_price_delta,
                                                            'is_featured' => $product->is_featured,
                                                            'is_active' => $product->is_active,
                                                            'addon_ids' => $product->addOns->pluck('id')->values()->all(),
                                                            'recipes_count' => $product->recipes_count,
                                                        ]) }})"
                                                        class="w-full min-h-11 px-3.5 py-2 text-left text-coffee-950 hover:bg-cream-100 transition-colors font-medium flex items-center gap-2">
                                                    Edit Data
                                                </button>
                                                <form action="{{ route('admin.products.toggle_status', $product) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            role="menuitem"
                                                            class="w-full min-h-11 px-3.5 py-2 text-left text-coffee-950 hover:bg-cream-100 transition-colors font-medium flex items-center gap-2">
                                                        {{ $product->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </form>
                                                <div class="my-1 border-t border-beige-200"></div>
                                                <button type="button"
                                                        role="menuitem"
                                                        @click="closeMenu(); openDelete('{{ route('admin.products.destroy', $product) }}', {{ \Illuminate\Support\Js::from($product->name) }})"
                                                        class="w-full min-h-11 px-3.5 py-2 text-left text-danger hover:bg-cream-100 transition-colors font-semibold flex items-center gap-2">
                                                    Hapus
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $products->links('vendor.pagination.admin') }}
            @endif
        </div>

        {{-- Modal Tambah Produk --}}
        <div x-cloak x-show="createModal" role="dialog" aria-modal="true" aria-labelledby="create-product-title"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60">
            <div class="bg-surface rounded-modal max-w-xl w-[92%] sm:w-full p-6 sm:p-7 shadow-modal border border-beige-200 space-y-4 max-h-[90vh] overflow-y-auto" @click.away="createModal = false">
                <div class="flex items-center justify-between border-b border-beige-200 pb-3">
                    <h2 id="create-product-title" class="font-heading text-lg font-semibold text-coffee-950">Tambah Produk Menu</h2>
                    <button type="button" @click="createModal = false" aria-label="Tutup modal" class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full text-ink-secondary hover:bg-cream-100">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>

                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_admin_product_form" value="create">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="create_prod_name" class="block text-xs font-semibold text-coffee-950 mb-1.5">Nama Menu <span class="text-danger">*</span></label>
                            <input id="create_prod_name" type="text" name="name" value="{{ old('_admin_product_form') === 'create' ? old('name') : '' }}" required
                                   class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        </div>
                        <div>
                            <label for="create_prod_cat" class="block text-xs font-semibold text-coffee-950 mb-1.5">Kategori <span class="text-danger">*</span></label>
                            <select id="create_prod_cat" name="category_id" required
                                    class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('_admin_product_form') === 'create' && (int) old('category_id') === $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="create_prod_type" class="block text-xs font-semibold text-coffee-950 mb-1.5">Tipe Produk <span class="text-danger">*</span></label>
                            <select id="create_prod_type" name="type" x-model="createType" required
                                    class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                                <option value="racikan">Racikan (Pakai Resep BoM)</option>
                                <option value="jadi">Produk Jadi (Potong Stok 1:1)</option>
                            </select>
                        </div>

                        <div>
                            <label for="create_prod_price" class="block text-xs font-semibold text-coffee-950 mb-1.5">Harga Jual Dasar (Rp) <span class="text-danger">*</span></label>
                            <input id="create_prod_price" type="number" min="0" name="price" value="{{ old('_admin_product_form') === 'create' ? old('price', 18000) : 18000 }}" required
                                   class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink tabular-nums border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        </div>
                    </div>

                    <div x-show="createType === 'jadi'">
                        <label for="create_prod_stock" class="block text-xs font-semibold text-coffee-950 mb-1.5">Tautkan Item Stok Produk Jadi <span class="text-danger">*</span></label>
                        <select id="create_prod_stock" name="stock_item_id" :required="createType === 'jadi'"
                                class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                            <option value="">-- Pilih Item Stok --</option>
                            @foreach($jadiStockItems as $si)
                                <option value="{{ $si->id }}">{{ $si->name }} (Stok: {{ number_format($si->current_stock, 0, ',', '.') }} {{ $si->unit }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div x-show="createType === 'racikan'" class="space-y-3 p-4 rounded-input bg-cream-100 border border-beige-200">
                        <div class="flex flex-wrap items-center gap-4">
                            <label class="inline-flex items-center gap-2 text-xs font-medium text-ink min-h-9">
                                <input type="checkbox" name="has_hot" value="1" checked class="w-4 h-4 rounded border-beige-300 text-coffee-800 focus:ring-coffee-800">
                                <span>Tersedia Varian Hot</span>
                            </label>
                            <label class="inline-flex items-center gap-2 text-xs font-medium text-ink min-h-9">
                                <input type="checkbox" name="has_ice" value="1" x-model="createHasIce" class="w-4 h-4 rounded border-beige-300 text-coffee-800 focus:ring-coffee-800">
                                <span>Tersedia Varian Ice</span>
                            </label>
                        </div>

                        <div x-show="createHasIce">
                            <label for="create_prod_ice_delta" class="block text-xs font-semibold text-coffee-950 mb-1.5">Selisih Harga Varian Ice (Rp)</label>
                            <input id="create_prod_ice_delta" type="number" min="0" name="ice_price_delta" value="{{ old('_admin_product_form') === 'create' ? old('ice_price_delta', 0) : 0 }}"
                                   class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink tabular-nums border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        </div>

                        @if($addonProducts->isNotEmpty())
                            <div>
                                <span class="block text-xs font-semibold text-coffee-950 mb-1.5">Add-On yang Diizinkan</span>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($addonProducts as $ao)
                                        <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface border border-beige-200 text-xs text-coffee-950">
                                            <input type="checkbox" name="add_ons[]" value="{{ $ao->id }}" class="w-3.5 h-3.5 rounded border-beige-300 text-coffee-800 focus:ring-coffee-800">
                                            <span>{{ $ao->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <p class="text-[11px] text-ink-secondary">
                            Setelah disimpan, Anda akan langsung diarahkan ke halaman <strong>Resep (BoM)</strong> untuk mengisi takaran bahan sebelum menu diaktifkan.
                        </p>
                    </div>

                    <div>
                        <label for="create_prod_desc" class="block text-xs font-semibold text-coffee-950 mb-1.5">Deskripsi Singkat</label>
                        <textarea id="create_prod_desc" name="description" rows="2"
                                  class="w-full px-3.5 py-2 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">{{ old('_admin_product_form') === 'create' ? old('description') : '' }}</textarea>
                    </div>

                    <div>
                        <label for="create_prod_photo" class="block text-xs font-semibold text-coffee-950 mb-1.5">Foto Menu (Opsional, JPG/PNG/WebP maks. 2 MB)</label>
                        <input id="create_prod_photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp"
                               class="w-full min-h-11 text-xs text-ink file:mr-3 file:min-h-9 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-coffee-800 file:text-surface hover:file:bg-coffee-950 p-2 rounded-input bg-cream-100 border border-beige-200">
                    </div>

                    <div class="flex flex-wrap items-center gap-4">
                        <label class="inline-flex items-center gap-2 text-xs font-medium text-ink min-h-9">
                            <input type="checkbox" name="is_featured" value="1" class="w-4 h-4 rounded border-beige-300 text-coffee-800 focus:ring-coffee-800">
                            <span>Tampilkan di Menu Unggulan</span>
                        </label>
                        <label x-show="createType === 'jadi'" class="inline-flex items-center gap-2 text-xs font-medium text-ink min-h-9">
                            <input type="checkbox" name="is_active" value="1" :disabled="createType === 'racikan'" class="w-4 h-4 rounded border-beige-300 text-coffee-800 focus:ring-coffee-800">
                            <span>Aktifkan langsung di katalog</span>
                        </label>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-beige-200">
                        <button type="button" @click="createModal = false" class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950">Batal</button>
                        <button type="submit" class="min-h-11 px-5 py-2 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950">Simpan Produk</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Edit Produk --}}
        <div x-cloak x-show="editModal" role="dialog" aria-modal="true" aria-labelledby="edit-product-title"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60">
            <div class="bg-surface rounded-modal max-w-xl w-[92%] sm:w-full p-6 sm:p-7 shadow-modal border border-beige-200 space-y-4 max-h-[90vh] overflow-y-auto" @click.away="editModal = false">
                <div class="flex items-center justify-between border-b border-beige-200 pb-3">
                    <h2 id="edit-product-title" class="font-heading text-lg font-semibold text-coffee-950">Edit Produk Menu</h2>
                    <button type="button" @click="editModal = false" aria-label="Tutup modal" class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full text-ink-secondary hover:bg-cream-100">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>

                <form :action="editAction" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_admin_product_form" value="edit">
                    <input type="hidden" name="_edit_action" :value="editAction">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="edit_prod_name" class="block text-xs font-semibold text-coffee-950 mb-1.5">Nama Menu <span class="text-danger">*</span></label>
                            <input id="edit_prod_name" type="text" name="name" x-model="editName" required
                                   class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        </div>
                        <div>
                            <label for="edit_prod_cat" class="block text-xs font-semibold text-coffee-950 mb-1.5">Kategori <span class="text-danger">*</span></label>
                            <select id="edit_prod_cat" name="category_id" x-model="editCategoryId" required
                                    class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="edit_prod_type" class="block text-xs font-semibold text-coffee-950 mb-1.5">Tipe Produk <span class="text-danger">*</span></label>
                            <select id="edit_prod_type" name="type" x-model="editType" required
                                    class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                                <option value="racikan">Racikan (Pakai Resep BoM)</option>
                                <option value="jadi">Produk Jadi (Potong Stok 1:1)</option>
                            </select>
                        </div>

                        <div>
                            <label for="edit_prod_price" class="block text-xs font-semibold text-coffee-950 mb-1.5">Harga Jual Dasar (Rp) <span class="text-danger">*</span></label>
                            <input id="edit_prod_price" type="number" min="0" name="price" x-model="editPrice" required
                                   class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink tabular-nums border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        </div>
                    </div>

                    <div x-show="editType === 'jadi'">
                        <label for="edit_prod_stock" class="block text-xs font-semibold text-coffee-950 mb-1.5">Tautkan Item Stok Produk Jadi <span class="text-danger">*</span></label>
                        <select id="edit_prod_stock" name="stock_item_id" x-model="editStockItemId" :required="editType === 'jadi'"
                                class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                            <option value="">-- Pilih Item Stok --</option>
                            @foreach($jadiStockItems as $si)
                                <option value="{{ $si->id }}">{{ $si->name }} (Stok: {{ number_format($si->current_stock, 0, ',', '.') }} {{ $si->unit }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div x-show="editType === 'racikan'" class="space-y-3 p-4 rounded-input bg-cream-100 border border-beige-200">
                        <div class="flex flex-wrap items-center gap-4">
                            <label class="inline-flex items-center gap-2 text-xs font-medium text-ink min-h-9">
                                <input type="checkbox" name="has_hot" value="1" x-model="editHasHot" class="w-4 h-4 rounded border-beige-300 text-coffee-800 focus:ring-coffee-800">
                                <span>Tersedia Varian Hot</span>
                            </label>
                            <label class="inline-flex items-center gap-2 text-xs font-medium text-ink min-h-9">
                                <input type="checkbox" name="has_ice" value="1" x-model="editHasIce" class="w-4 h-4 rounded border-beige-300 text-coffee-800 focus:ring-coffee-800">
                                <span>Tersedia Varian Ice</span>
                            </label>
                        </div>

                        <div x-show="editHasIce">
                            <label for="edit_prod_ice_delta" class="block text-xs font-semibold text-coffee-950 mb-1.5">Selisih Harga Varian Ice (Rp)</label>
                            <input id="edit_prod_ice_delta" type="number" min="0" name="ice_price_delta" x-model="editIceDelta"
                                   class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink tabular-nums border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        </div>

                        @if($addonProducts->isNotEmpty())
                            <div>
                                <span class="block text-xs font-semibold text-coffee-950 mb-1.5">Add-On yang Diizinkan</span>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($addonProducts as $ao)
                                        <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface border border-beige-200 text-xs text-coffee-950">
                                            <input type="checkbox" name="add_ons[]" value="{{ $ao->id }}"
                                                   :checked="editAddons.includes({{ $ao->id }})"
                                                   @change="toggleEditAddon({{ $ao->id }})"
                                                   class="w-3.5 h-3.5 rounded border-beige-300 text-coffee-800 focus:ring-coffee-800">
                                            <span>{{ $ao->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <div>
                        <label for="edit_prod_desc" class="block text-xs font-semibold text-coffee-950 mb-1.5">Deskripsi Singkat</label>
                        <textarea id="edit_prod_desc" name="description" rows="2" x-model="editDescription"
                                  class="w-full px-3.5 py-2 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800"></textarea>
                    </div>

                    <div>
                        <label for="edit_prod_photo" class="block text-xs font-semibold text-coffee-950 mb-1.5">Ganti Foto Menu (Opsional)</label>
                        <input id="edit_prod_photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp"
                               class="w-full min-h-11 text-xs text-ink file:mr-3 file:min-h-9 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-coffee-800 file:text-surface hover:file:bg-coffee-950 p-2 rounded-input bg-cream-100 border border-beige-200">
                    </div>

                    <div class="flex flex-wrap items-center gap-4">
                        <label class="inline-flex items-center gap-2 text-xs font-medium text-ink min-h-9">
                            <input type="checkbox" name="is_featured" value="1" x-model="editIsFeatured" class="w-4 h-4 rounded border-beige-300 text-coffee-800 focus:ring-coffee-800">
                            <span>Menu Unggulan</span>
                        </label>
                        <label class="inline-flex items-center gap-2 text-xs font-medium text-ink min-h-9">
                            <input type="checkbox" name="is_active" value="1" x-model="editIsActive" class="w-4 h-4 rounded border-beige-300 text-coffee-800 focus:ring-coffee-800">
                            <span>Menu Aktif</span>
                        </label>
                    </div>
                    <p x-show="editType === 'racikan' && editRecipeCount === 0" class="text-[11px] text-danger">
                        Produk racikan ini belum memiliki resep (BoM), sehingga tidak dapat diaktifkan sebelum minimal 1 bahan resep ditambahkan.
                    </p>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-beige-200">
                        <button type="button" @click="editModal = false" class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950">Batal</button>
                        <button type="submit" class="min-h-11 px-5 py-2 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Konfirmasi Hapus Produk --}}
        <div x-cloak x-show="deleteModal" role="dialog" aria-modal="true" aria-labelledby="delete-product-title"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60">
            <div class="bg-surface rounded-modal max-w-md w-[92%] sm:w-full max-h-[90vh] overflow-y-auto p-6 sm:p-7 shadow-modal border border-beige-200 space-y-4" @click.away="deleteModal = false">
                <h2 id="delete-product-title" class="font-heading text-lg font-semibold text-coffee-950">Hapus Produk</h2>
                <p class="text-xs leading-relaxed text-ink-secondary">
                    Produk <span class="font-semibold text-coffee-950" x-text="deleteName"></span> akan dihapus secara soft delete. Riwayat pesanan lama tetap aman tersimpan.
                </p>
                <form :action="deleteAction" method="POST" class="flex items-center justify-end gap-2 pt-2 border-t border-beige-200">
                    @csrf
                    @method('DELETE')
                    <button type="button" @click="deleteModal = false" class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950">Batal</button>
                    <button type="submit" class="min-h-11 px-5 py-2 rounded-full bg-danger text-surface text-xs font-semibold hover:opacity-90">Hapus Produk</button>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>
