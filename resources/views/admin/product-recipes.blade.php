<x-admin-layout>
    <x-slot:title>Resep (BoM) {{ $product->name }} - Admin JelangPulang</x-slot:title>

    <div x-data="{
            createModal: {{ old('_admin_recipe_form') === 'create' ? 'true' : 'false' }},
            editModal: {{ old('_admin_recipe_form') === 'edit' ? 'true' : 'false' }},
            editAction: @js(old('_edit_action', '')),
            editStockItemId: @js(old('_admin_recipe_form') === 'edit' ? old('stock_item_id', '') : ''),
            editVariant: @js(old('_admin_recipe_form') === 'edit' ? old('variant', 'all') : 'all'),
            editQty: @js(old('_admin_recipe_form') === 'edit' ? old('qty_per_portion', 1) : 1),
            editReplacesId: @js(old('_admin_recipe_form') === 'edit' ? old('replaces_stock_item_id', '') : ''),
            activeMenu: null,
            menuStyle: {},

            toggleMenu(id, el) {
                if (this.activeMenu === id) {
                    this.activeMenu = null;
                    return;
                }
                const rect = el.getBoundingClientRect();
                const flipUp = (window.innerHeight - rect.bottom) < 150 && rect.top > 150;
                const rightOffset = Math.max(8, window.innerWidth - rect.right);
                this.menuStyle = flipUp
                    ? { bottom: (window.innerHeight - rect.top + 6) + 'px', right: rightOffset + 'px' }
                    : { top: (rect.bottom + 6) + 'px', right: rightOffset + 'px' };
                this.activeMenu = id;
            },

            closeMenu() {
                this.activeMenu = null;
            },

            openEdit(actionUrl, recipe) {
                this.editAction = actionUrl;
                this.editStockItemId = String(recipe.stock_item_id);
                this.editVariant = recipe.variant || 'all';
                this.editQty = recipe.qty_per_portion;
                this.editReplacesId = recipe.replaces_stock_item_id ? String(recipe.replaces_stock_item_id) : '';
                this.editModal = true;
            }
         }"
         @keydown.escape.window="createModal = false; editModal = false; closeMenu()"
         @scroll.window="closeMenu()"
         @resize.window="closeMenu()"
         class="flex flex-col gap-6">

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <a href="{{ route('admin.products') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-coffee-800 hover:underline mb-2">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                    <span>Kembali ke Daftar Produk</span>
                </a>
                <h1 class="font-heading text-2xl sm:text-3xl font-bold text-coffee-950 tracking-tight">Resep (BoM): {{ $product->name }}</h1>
                <p class="text-sm text-ink-secondary mt-1">
                    {{ $product->category?->name }} &middot; Harga Dasar Rp {{ number_format($product->price, 0, ',', '.') }}
                    &middot; Status:
                    <span class="font-semibold {{ $product->is_active ? 'text-success' : 'text-danger' }}">
                        {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </p>
            </div>

            @if($product->isRacikan())
                <form action="{{ route('admin.products.toggle_status', $product) }}" method="POST" class="shrink-0">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="min-h-11 px-5 py-2.5 rounded-full text-xs font-semibold transition-colors {{ $product->is_active ? 'bg-cream-100 border border-beige-200 text-coffee-950 hover:bg-beige-200' : 'bg-success text-surface hover:opacity-90' }}">
                        {{ $product->is_active ? 'Nonaktifkan Produk' : 'Aktifkan Produk Sekarang' }}
                    </button>
                </form>
            @endif
        </div>

        @if($errors->any() && old('_admin_recipe_form'))
            <div role="alert" class="p-4 rounded-card bg-danger text-surface text-xs space-y-1">
                <p class="font-semibold text-sm">Data resep belum valid</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Indikator Estimasi HPP & Margin Kotor (FR-D13) --}}
        <section aria-labelledby="margin-heading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($marginSummary as $summary)
                <div class="p-5 rounded-card bg-surface border border-beige-200 shadow-card space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-coffee-950">{{ $summary['label'] }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold tabular-nums {{ $summary['margin_percent'] >= 50 ? 'bg-success text-surface' : ($summary['margin_percent'] >= 30 ? 'bg-warning text-ink' : 'bg-danger text-surface') }}">
                            Margin {{ number_format($summary['margin_percent'], 1, ',', '.') }}%
                        </span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 pt-2 border-t border-beige-200 text-xs tabular-nums">
                        <div>
                            <span class="block text-[11px] text-ink-secondary">Harga Jual</span>
                            <span class="font-semibold text-ink">Rp {{ number_format($summary['selling_price'], 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="block text-[11px] text-ink-secondary">Estimasi HPP</span>
                            <span class="font-semibold text-coffee-800">Rp {{ number_format($summary['hpp'], 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="block text-[11px] text-ink-secondary">Laba Kotor</span>
                            <span class="font-semibold {{ $summary['gross_profit'] >= 0 ? 'text-success' : 'text-danger' }}">Rp {{ number_format($summary['gross_profit'], 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </section>

        @if(!$product->isRacikan())
            <div class="p-5 rounded-card bg-surface border border-beige-200 shadow-card text-xs text-ink-secondary">
                Produk ini bertipe <strong>Produk Jadi</strong>, sehingga stok dipotong 1:1 langsung dari item stok
                <strong class="text-coffee-950">{{ $product->stockItem?->name ?? '-' }}</strong> tanpa daftar bahan resep.
            </div>
        @else
            <div class="bg-surface rounded-card border border-beige-200 shadow-card overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-beige-200 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <h2 class="text-sm font-semibold text-coffee-950">Komposisi Bahan &amp; Kemasan (BoM)</h2>
                        <span class="px-2 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-[11px] font-medium text-ink-secondary tabular-nums">
                            {{ $product->recipes->count() }} baris
                        </span>
                    </div>
                    <button type="button"
                            @click="createModal = true"
                            class="min-h-11 px-4 py-2 rounded-full bg-coffee-800 text-surface hover:bg-coffee-950 transition-colors inline-flex items-center justify-center gap-2 text-xs font-semibold shrink-0">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14" />
                            <path d="M12 5v14" />
                        </svg>
                        <span>Tambah Bahan Resep</span>
                    </button>
                </div>

                @if($product->recipes->isEmpty())
                    <div class="p-10 text-center text-xs text-ink-secondary">
                        Belum ada bahan baku atau kemasan yang dipetakan untuk menu ini. Tambahkan minimal 1 bahan agar produk dapat diaktifkan.
                    </div>
                @else
                    <div class="overflow-x-auto" @scroll="closeMenu()">
                        <table class="w-full text-left text-xs">
                            <thead class="border-b border-beige-200 bg-cream-100 text-ink-secondary font-semibold">
                                <tr>
                                    <th class="pl-5 sm:pl-6 pr-3.5 py-3.5 whitespace-nowrap">Bahan Baku / Kemasan</th>
                                    <th class="px-3.5 py-3.5 whitespace-nowrap">Tipe</th>
                                    <th class="px-3.5 py-3.5 text-center whitespace-nowrap">Varian</th>
                                    <th class="px-3.5 py-3.5 text-right whitespace-nowrap">Takaran / Porsi</th>
                                    <th class="px-3.5 py-3.5 text-right whitespace-nowrap">Estimasi Biaya</th>
                                    @if($isAddonCategory)
                                        <th class="px-3.5 py-3.5 whitespace-nowrap">Menggantikan</th>
                                    @endif
                                    <th class="pl-3.5 pr-5 sm:pr-6 py-3.5 text-right whitespace-nowrap">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-beige-200">
                                @foreach($product->recipes as $recipe)
                                    @php
                                        $stock = $recipe->stockItem;
                                        $lineCost = (int) round($recipe->qty_per_portion * ($stock?->last_purchase_cost ?? 0));
                                    @endphp
                                    <tr class="hover:bg-cream-100/60">
                                        <td class="pl-5 sm:pl-6 pr-3.5 py-3.5 font-semibold text-ink whitespace-nowrap">
                                            {{ $stock?->name ?? 'Item tidak ditemukan' }}
                                        </td>
                                        <td class="px-3.5 py-3.5 text-ink-secondary capitalize whitespace-nowrap">
                                            {{ $stock?->type === 'kemasan' ? 'Kemasan' : 'Bahan Baku' }}
                                        </td>
                                        <td class="px-3.5 py-3.5 text-center whitespace-nowrap">
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold uppercase {{ $recipe->variant === 'ice' ? 'bg-info/15 text-info' : ($recipe->variant === 'hot' ? 'bg-danger/15 text-danger' : 'bg-cream-100 border border-beige-200 text-coffee-950') }}">
                                                {{ $recipe->variant === 'all' ? 'Semua' : $recipe->variant }}
                                            </span>
                                        </td>
                                        <td class="px-3.5 py-3.5 text-right font-semibold text-coffee-950 tabular-nums whitespace-nowrap">
                                            {{ rtrim(rtrim(number_format($recipe->qty_per_portion, 2, ',', '.'), '0'), ',') }} {{ $stock?->unit }}
                                        </td>
                                        <td class="px-3.5 py-3.5 text-right text-ink-secondary tabular-nums whitespace-nowrap">
                                            Rp {{ number_format($lineCost, 0, ',', '.') }}
                                        </td>
                                        @if($isAddonCategory)
                                            <td class="px-3.5 py-3.5 text-ink-secondary whitespace-nowrap">
                                                {{ $recipe->replacedStockItem?->name ?? '-' }}
                                            </td>
                                        @endif
                                        <td class="pl-3.5 pr-5 sm:pr-6 py-3.5 text-right whitespace-nowrap">
                                            <div class="inline-block text-left"
                                                 @click.outside="if (activeMenu === {{ $recipe->id }}) closeMenu()">
                                                <button type="button"
                                                        @click="toggleMenu({{ $recipe->id }}, $event.currentTarget)"
                                                        :aria-expanded="(activeMenu === {{ $recipe->id }}).toString()"
                                                        aria-haspopup="true"
                                                        aria-label="Aksi bahan {{ $stock?->name }}"
                                                        class="w-11 h-11 rounded-input bg-cream-100 border border-beige-200 text-coffee-950 hover:bg-beige-200 inline-flex items-center justify-center transition-colors">
                                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <circle cx="12" cy="5" r="1" />
                                                        <circle cx="12" cy="12" r="1" />
                                                        <circle cx="12" cy="19" r="1" />
                                                    </svg>
                                                </button>

                                                <div x-show="activeMenu === {{ $recipe->id }}"
                                                     x-cloak
                                                     x-transition.opacity.duration.100ms
                                                     :style="menuStyle"
                                                     role="menu"
                                                     class="fixed z-50 w-44 rounded-card bg-surface border border-beige-200 shadow-lg py-1 text-left text-xs">
                                                    <button type="button"
                                                            role="menuitem"
                                                            @click="closeMenu(); openEdit('{{ route('admin.products.recipes.update', [$product, $recipe]) }}', {{ \Illuminate\Support\Js::encode([
                                                                'stock_item_id' => $recipe->stock_item_id,
                                                                'variant' => $recipe->variant,
                                                                'qty_per_portion' => $recipe->qty_per_portion,
                                                                'replaces_stock_item_id' => $recipe->replaces_stock_item_id,
                                                            ]) }})"
                                                            class="w-full min-h-11 px-3.5 py-2 text-left text-coffee-950 hover:bg-cream-100 transition-colors font-medium flex items-center gap-2">
                                                        Edit Takaran
                                                    </button>
                                                    <div class="my-1 border-t border-beige-200"></div>
                                                    <form action="{{ route('admin.products.recipes.destroy', [$product, $recipe]) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                role="menuitem"
                                                                class="w-full min-h-11 px-3.5 py-2 text-left text-danger hover:bg-cream-100 transition-colors font-semibold flex items-center gap-2">
                                                            Hapus Bahan
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @endif

        {{-- Modal Tambah Bahan Resep --}}
        <div x-cloak x-show="createModal" role="dialog" aria-modal="true" aria-labelledby="create-recipe-title"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60">
            <div class="bg-surface rounded-modal max-w-md w-[92%] sm:w-full max-h-[90vh] overflow-y-auto p-6 sm:p-7 shadow-modal border border-beige-200 space-y-4" @click.away="createModal = false">
                <div class="flex items-center justify-between border-b border-beige-200 pb-3">
                    <h2 id="create-recipe-title" class="font-heading text-lg font-semibold text-coffee-950">Tambah Bahan Resep</h2>
                    <button type="button" @click="createModal = false" aria-label="Tutup modal" class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full text-ink-secondary hover:bg-cream-100">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>

                <form action="{{ route('admin.products.recipes.store', $product) }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_admin_recipe_form" value="create">

                    <div>
                        <label for="create_rcp_stock" class="block text-xs font-semibold text-coffee-950 mb-1.5">Bahan Baku / Kemasan <span class="text-danger">*</span></label>
                        <select id="create_rcp_stock" name="stock_item_id" required
                                class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                            <option value="">-- Pilih Bahan atau Kemasan --</option>
                            @foreach($stockItems as $si)
                                <option value="{{ $si->id }}">[{{ $si->type === 'kemasan' ? 'Kemasan' : 'Bahan' }}] {{ $si->name }} ({{ $si->unit }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="create_rcp_variant" class="block text-xs font-semibold text-coffee-950 mb-1.5">Berlaku untuk Varian <span class="text-danger">*</span></label>
                            <select id="create_rcp_variant" name="variant" required
                                    class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                                <option value="all">Semua Varian</option>
                                <option value="ice">Khusus Ice</option>
                                <option value="hot">Khusus Hot</option>
                            </select>
                        </div>

                        <div>
                            <label for="create_rcp_qty" class="block text-xs font-semibold text-coffee-950 mb-1.5">Takaran / Porsi <span class="text-danger">*</span></label>
                            <input id="create_rcp_qty" type="number" step="0.01" min="0.01" name="qty_per_portion" value="{{ old('_admin_recipe_form') === 'create' ? old('qty_per_portion', 1) : 1 }}" required
                                   class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink tabular-nums border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        </div>
                    </div>

                    @if($isAddonCategory)
                        <div>
                            <label for="create_rcp_replaces" class="block text-xs font-semibold text-coffee-950 mb-1.5">Menggantikan Bahan Dasar (Opsional)</label>
                            <select id="create_rcp_replaces" name="replaces_stock_item_id"
                                    class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                                <option value="">-- Tidak Menggantikan Bahan --</option>
                                @foreach($stockItems as $si)
                                    <option value="{{ $si->id }}">{{ $si->name }} ({{ $si->unit }})</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-beige-200">
                        <button type="button" @click="createModal = false" class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950">Batal</button>
                        <button type="submit" class="min-h-11 px-5 py-2 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950">Tambahkan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Edit Bahan Resep --}}
        <div x-cloak x-show="editModal" role="dialog" aria-modal="true" aria-labelledby="edit-recipe-title"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60">
            <div class="bg-surface rounded-modal max-w-md w-[92%] sm:w-full max-h-[90vh] overflow-y-auto p-6 sm:p-7 shadow-modal border border-beige-200 space-y-4" @click.away="editModal = false">
                <div class="flex items-center justify-between border-b border-beige-200 pb-3">
                    <h2 id="edit-recipe-title" class="font-heading text-lg font-semibold text-coffee-950">Edit Takaran Resep</h2>
                    <button type="button" @click="editModal = false" aria-label="Tutup modal" class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full text-ink-secondary hover:bg-cream-100">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>

                <form :action="editAction" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_admin_recipe_form" value="edit">
                    <input type="hidden" name="_edit_action" :value="editAction">

                    <div>
                        <label for="edit_rcp_stock" class="block text-xs font-semibold text-coffee-950 mb-1.5">Bahan Baku / Kemasan <span class="text-danger">*</span></label>
                        <select id="edit_rcp_stock" name="stock_item_id" x-model="editStockItemId" required
                                class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                            @foreach($stockItems as $si)
                                <option value="{{ $si->id }}">[{{ $si->type === 'kemasan' ? 'Kemasan' : 'Bahan' }}] {{ $si->name }} ({{ $si->unit }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="edit_rcp_variant" class="block text-xs font-semibold text-coffee-950 mb-1.5">Varian <span class="text-danger">*</span></label>
                            <select id="edit_rcp_variant" name="variant" x-model="editVariant" required
                                    class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                                <option value="all">Semua Varian</option>
                                <option value="ice">Khusus Ice</option>
                                <option value="hot">Khusus Hot</option>
                            </select>
                        </div>

                        <div>
                            <label for="edit_rcp_qty" class="block text-xs font-semibold text-coffee-950 mb-1.5">Takaran / Porsi <span class="text-danger">*</span></label>
                            <input id="edit_rcp_qty" type="number" step="0.01" min="0.01" name="qty_per_portion" x-model="editQty" required
                                   class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink tabular-nums border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        </div>
                    </div>

                    @if($isAddonCategory)
                        <div>
                            <label for="edit_rcp_replaces" class="block text-xs font-semibold text-coffee-950 mb-1.5">Menggantikan Bahan Dasar</label>
                            <select id="edit_rcp_replaces" name="replaces_stock_item_id" x-model="editReplacesId"
                                    class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                                <option value="">-- Tidak Menggantikan Bahan --</option>
                                @foreach($stockItems as $si)
                                    <option value="{{ $si->id }}">{{ $si->name }} ({{ $si->unit }})</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-beige-200">
                        <button type="button" @click="editModal = false" class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950">Batal</button>
                        <button type="submit" class="min-h-11 px-5 py-2 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>
