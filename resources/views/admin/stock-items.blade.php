<x-admin-layout>
    <x-slot:title>Stok Bahan &amp; Kemasan - Admin JelangPulang</x-slot:title>

    <div x-data="{
            createModal: {{ old('_admin_stock_form') === 'create' ? 'true' : 'false' }},
            editModal: {{ old('_admin_stock_form') === 'edit' ? 'true' : 'false' }},
            deleteModal: false,
            editAction: @js(old('_edit_action', '')),
            editName: @js(old('name', '')),
            editType: @js(old('type', 'bahan')),
            editUnit: @js(old('unit', 'gram')),
            editMinStock: @js(old('min_stock', 0)),
            editLastCost: @js(old('last_purchase_cost', 0)),
            editCurrentStockLabel: @js(old('_current_stock_label', '')),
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
                const flipUp = (window.innerHeight - rect.bottom) < 170 && rect.top > 170;
                const rightOffset = Math.max(8, window.innerWidth - rect.right);
                this.menuStyle = flipUp
                    ? { bottom: (window.innerHeight - rect.top + 6) + 'px', right: rightOffset + 'px' }
                    : { top: (rect.bottom + 6) + 'px', right: rightOffset + 'px' };
                this.activeMenu = id;
            },

            closeMenu() {
                this.activeMenu = null;
            },

            openEdit(actionUrl, item) {
                this.editAction = actionUrl;
                this.editName = item.name || '';
                this.editType = item.type || 'bahan';
                this.editUnit = item.unit || 'gram';
                this.editMinStock = item.min_stock ?? 0;
                this.editLastCost = item.last_purchase_cost ?? 0;
                this.editCurrentStockLabel = item.current_stock_label || '';
                this.editModal = true;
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
            <h1 class="font-heading text-2xl sm:text-3xl font-bold text-coffee-950 tracking-tight">Master Stok Bahan &amp; Kemasan</h1>
            <p class="text-sm text-ink-secondary mt-1">
                Kelola daftar bahan baku, kemasan, produk jadi, satuan pakai terkecil, batas stok minimum, dan harga satuan untuk estimasi HPP.
            </p>
        </div>

        @if($errors->any() && old('_admin_stock_form'))
            <div role="alert" class="p-4 rounded-card bg-danger text-surface text-xs space-y-1">
                <p class="font-semibold text-sm">Data item stok belum valid</p>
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
                    'bahan' => 'Bahan Baku (' . $counts['bahan'] . ')',
                    'kemasan' => 'Kemasan (' . $counts['kemasan'] . ')',
                    'jadi' => 'Produk Jadi (' . $counts['jadi'] . ')',
                ] as $key => $label)
                    <a href="{{ route('admin.stock_items', ['type' => $key, 'alert' => $alert, 'search' => $search]) }}"
                       class="min-h-11 inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold transition-colors tabular-nums {{ $type === $key && $alert !== 'low' ? 'bg-coffee-800 text-surface' : 'bg-cream-100 text-ink-secondary hover:bg-beige-200 hover:text-coffee-950' }}">
                        {{ $label }}
                    </a>
                @endforeach

                <a href="{{ route('admin.stock_items', ['type' => 'all', 'alert' => $alert === 'low' ? 'all' : 'low', 'search' => $search]) }}"
                   class="min-h-11 inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold transition-colors tabular-nums {{ $alert === 'low' ? 'bg-danger text-surface' : 'bg-cream-100 border border-beige-200 text-danger hover:bg-beige-200' }}">
                    Stok Menipis / Habis ({{ $counts['low'] }})
                </a>
            </div>

            <form action="{{ route('admin.stock_items') }}" method="GET" data-live-search class="flex flex-col sm:flex-row sm:items-center gap-3 pt-3.5 border-t border-beige-200">
                <input type="hidden" name="type" value="{{ $type }}">
                <input type="hidden" name="alert" value="{{ $alert }}">
                <div class="flex-1 min-w-0 relative flex items-center">
                    <label for="stock-search" class="sr-only">Cari nama bahan atau kemasan</label>
                    <svg class="w-4 h-4 absolute left-3.5 text-ink-secondary pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                    <input id="stock-search" type="text" name="search" value="{{ $search }}"
                           placeholder="Cari nama bahan baku, kemasan, atau produk jadi..."
                           class="w-full min-h-11 pl-10 pr-4 py-2.5 rounded-input bg-surface text-sm text-ink placeholder:text-ink-secondary border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button type="submit" class="min-h-11 px-6 py-2.5 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 transition-colors">
                        Terapkan
                    </button>
                    <span data-live-results="reset" class="contents">
                        @if($search !== '' || $type !== 'all' || $alert !== 'all')
                            <a href="{{ route('admin.stock_items') }}" class="min-h-11 px-4 py-2.5 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950 hover:bg-beige-200 inline-flex items-center">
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
                    <h2 class="text-sm font-semibold text-coffee-950">Daftar Item Stok</h2>
                    <span class="px-2 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-[11px] font-medium text-ink-secondary tabular-nums">
                        {{ $stockItems->total() }} item
                    </span>
                </div>
                <button type="button"
                        @click="createModal = true"
                        class="min-h-11 px-4 py-2 rounded-full bg-coffee-800 text-surface hover:bg-coffee-950 transition-colors inline-flex items-center justify-center gap-2 text-xs font-semibold shrink-0">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14" />
                        <path d="M12 5v14" />
                    </svg>
                    <span>Tambah Item Stok</span>
                </button>
            </div>

            @if($stockItems->isEmpty())
                <div class="p-10 text-center text-xs text-ink-secondary">
                    Tidak ada item stok yang sesuai dengan filter saat ini.
                </div>
            @else
                <div class="overflow-x-auto" @scroll="closeMenu()">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-beige-200 bg-cream-100 text-ink-secondary font-semibold">
                            <tr>
                                <th class="pl-5 sm:pl-6 pr-3.5 py-3.5 whitespace-nowrap">Nama Item</th>
                                <th class="px-3.5 py-3.5 whitespace-nowrap">Tipe</th>
                                <th class="px-3.5 py-3.5 text-right whitespace-nowrap">Stok Saat Ini</th>
                                <th class="px-3.5 py-3.5 text-right whitespace-nowrap">Stok Minimum</th>
                                <th class="px-3.5 py-3.5 text-right whitespace-nowrap">Harga / Satuan</th>
                                <th class="px-3.5 py-3.5 text-center whitespace-nowrap">Status</th>
                                <th class="pl-3.5 pr-5 sm:pr-6 py-3.5 text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-beige-200">
                            @foreach($stockItems as $item)
                                @php
                                    $isLow = $item->is_active && $item->current_stock <= $item->min_stock;
                                    $typeLabel = match ($item->type) {
                                        'bahan' => 'Bahan Baku',
                                        'kemasan' => 'Kemasan',
                                        'jadi' => 'Produk Jadi',
                                        default => ucfirst($item->type),
                                    };
                                @endphp
                                <tr class="hover:bg-cream-100/60">
                                    <td class="pl-5 sm:pl-6 pr-3.5 py-3.5 whitespace-nowrap">
                                        <div class="font-semibold text-ink flex items-center gap-2">
                                            <span>{{ $item->name }}</span>
                                            @if($isLow)
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $item->current_stock <= 0 ? 'bg-danger text-surface' : 'bg-warning text-ink' }}">
                                                    {{ $item->current_stock <= 0 ? 'Habis' : 'Menipis' }}
                                                </span>
                                            @endif
                                        </div>
                                        <span class="text-[11px] text-ink-secondary">Dipakai pada {{ $item->recipes_count }} baris resep</span>
                                    </td>
                                    <td class="px-3.5 py-3.5 whitespace-nowrap">
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-cream-100 border border-beige-200 text-coffee-950">
                                            {{ $typeLabel }}
                                        </span>
                                    </td>
                                    <td class="px-3.5 py-3.5 text-right font-semibold tabular-nums whitespace-nowrap {{ $isLow ? 'text-danger' : 'text-coffee-950' }}">
                                        {{ number_format($item->current_stock, $item->unit === 'pcs' ? 0 : 1, ',', '.') }} {{ $item->unit }}
                                    </td>
                                    <td class="px-3.5 py-3.5 text-right text-ink-secondary tabular-nums whitespace-nowrap">
                                        {{ number_format($item->min_stock, $item->unit === 'pcs' ? 0 : 1, ',', '.') }} {{ $item->unit }}
                                    </td>
                                    <td class="px-3.5 py-3.5 text-right text-coffee-950 tabular-nums whitespace-nowrap">
                                        Rp {{ number_format($item->last_purchase_cost, 0, ',', '.') }} / {{ $item->unit }}
                                    </td>
                                    <td class="px-3.5 py-3.5 text-center whitespace-nowrap">
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $item->is_active ? 'bg-success text-surface' : 'bg-danger text-surface' }}">
                                            {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="pl-3.5 pr-5 sm:pr-6 py-3.5 text-right whitespace-nowrap">
                                        <div class="inline-block text-left"
                                             @click.outside="if (activeMenu === {{ $item->id }}) closeMenu()">
                                            <button type="button"
                                                    @click="toggleMenu({{ $item->id }}, $event.currentTarget)"
                                                    :aria-expanded="(activeMenu === {{ $item->id }}).toString()"
                                                    aria-haspopup="true"
                                                    aria-label="Aksi untuk {{ $item->name }}"
                                                    class="w-11 h-11 rounded-input bg-cream-100 border border-beige-200 text-coffee-950 hover:bg-beige-200 inline-flex items-center justify-center transition-colors">
                                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <circle cx="12" cy="5" r="1" />
                                                    <circle cx="12" cy="12" r="1" />
                                                    <circle cx="12" cy="19" r="1" />
                                                </svg>
                                            </button>

                                            <div x-show="activeMenu === {{ $item->id }}"
                                                 x-cloak
                                                 x-transition.opacity.duration.100ms
                                                 :style="menuStyle"
                                                 role="menu"
                                                 class="fixed z-50 w-44 rounded-card bg-surface border border-beige-200 shadow-lg py-1 text-left text-xs">
                                                <button type="button"
                                                        role="menuitem"
                                                        @click="closeMenu(); openEdit('{{ route('admin.stock_items.update', $item) }}', {{ \Illuminate\Support\Js::encode(['name' => $item->name, 'type' => $item->type, 'unit' => $item->unit, 'min_stock' => $item->min_stock, 'last_purchase_cost' => $item->last_purchase_cost, 'current_stock_label' => number_format($item->current_stock, $item->unit === 'pcs' ? 0 : 1, ',', '.') . ' ' . $item->unit]) }})"
                                                        class="w-full min-h-11 px-3.5 py-2 text-left text-coffee-950 hover:bg-cream-100 transition-colors font-medium flex items-center gap-2">
                                                    Edit Data
                                                </button>
                                                <form action="{{ route('admin.stock_items.toggle_status', $item) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            role="menuitem"
                                                            class="w-full min-h-11 px-3.5 py-2 text-left text-coffee-950 hover:bg-cream-100 transition-colors font-medium flex items-center gap-2">
                                                        {{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </form>
                                                <div class="my-1 border-t border-beige-200"></div>
                                                <button type="button"
                                                        role="menuitem"
                                                        @click="closeMenu(); openDelete('{{ route('admin.stock_items.destroy', $item) }}', {{ \Illuminate\Support\Js::from($item->name) }})"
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

                {{ $stockItems->links('vendor.pagination.admin') }}
            @endif
        </div>

        {{-- Modal Tambah Item Stok --}}
        <div x-cloak x-show="createModal" role="dialog" aria-modal="true" aria-labelledby="create-stock-title"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60">
            <div class="bg-surface rounded-modal max-w-lg w-[92%] sm:w-full p-6 sm:p-7 shadow-modal border border-beige-200 space-y-4 max-h-[90vh] overflow-y-auto" @click.away="createModal = false">
                <div class="flex items-center justify-between border-b border-beige-200 pb-3">
                    <h2 id="create-stock-title" class="font-heading text-lg font-semibold text-coffee-950">Tambah Item Stok</h2>
                    <button type="button" @click="createModal = false" aria-label="Tutup modal" class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full text-ink-secondary hover:bg-cream-100">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>

                <form action="{{ route('admin.stock_items.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_admin_stock_form" value="create">

                    <div>
                        <label for="create_stock_name" class="block text-xs font-semibold text-coffee-950 mb-1.5">Nama Item Stok <span class="text-danger">*</span></label>
                        <input id="create_stock_name" type="text" name="name" value="{{ old('_admin_stock_form') === 'create' ? old('name') : '' }}" required
                               placeholder="Contoh: Biji Kopi House Blend / Cup Dingin 12oz"
                               class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="create_stock_type" class="block text-xs font-semibold text-coffee-950 mb-1.5">Tipe <span class="text-danger">*</span></label>
                            <select id="create_stock_type" name="type" required
                                    class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                                <option value="bahan" {{ old('_admin_stock_form') === 'create' && old('type') === 'bahan' ? 'selected' : '' }}>Bahan Baku</option>
                                <option value="kemasan" {{ old('_admin_stock_form') === 'create' && old('type') === 'kemasan' ? 'selected' : '' }}>Kemasan</option>
                                <option value="jadi" {{ old('_admin_stock_form') === 'create' && old('type') === 'jadi' ? 'selected' : '' }}>Produk Jadi (1:1)</option>
                            </select>
                        </div>

                        <div>
                            <label for="create_stock_unit" class="block text-xs font-semibold text-coffee-950 mb-1.5">Satuan Pakai Terkecil <span class="text-danger">*</span></label>
                            <select id="create_stock_unit" name="unit" required
                                    class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                                <option value="gram" {{ old('_admin_stock_form') === 'create' && old('unit') === 'gram' ? 'selected' : '' }}>gram</option>
                                <option value="ml" {{ old('_admin_stock_form') === 'create' && old('unit') === 'ml' ? 'selected' : '' }}>ml</option>
                                <option value="pcs" {{ old('_admin_stock_form') === 'create' && old('unit') === 'pcs' ? 'selected' : '' }}>pcs</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="create_stock_initial" class="block text-xs font-semibold text-coffee-950 mb-1.5">Stok Awal</label>
                            <input id="create_stock_initial" type="number" step="0.01" min="0" name="initial_stock" value="{{ old('_admin_stock_form') === 'create' ? old('initial_stock', 0) : 0 }}"
                                   class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink tabular-nums border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        </div>

                        <div>
                            <label for="create_stock_min" class="block text-xs font-semibold text-coffee-950 mb-1.5">Stok Minimum <span class="text-danger">*</span></label>
                            <input id="create_stock_min" type="number" step="0.01" min="0" name="min_stock" value="{{ old('_admin_stock_form') === 'create' ? old('min_stock', 0) : 0 }}" required
                                   class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink tabular-nums border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        </div>

                        <div>
                            <label for="create_stock_cost" class="block text-xs font-semibold text-coffee-950 mb-1.5">Harga / Satuan (Rp) <span class="text-danger">*</span></label>
                            <input id="create_stock_cost" type="number" min="0" name="last_purchase_cost" value="{{ old('_admin_stock_form') === 'create' ? old('last_purchase_cost', 0) : 0 }}" required
                                   class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink tabular-nums border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        </div>
                    </div>

                    <p class="text-[11px] text-ink-secondary bg-cream-100 border border-beige-200 rounded-input p-3">
                        Harga per satuan dipakai untuk estimasi HPP (contoh: Rp 180.000/kg ditulis <strong>180</strong> per gram). Perubahan stok setelah dibuat dicatat lewat Restock atau Stock Opname.
                    </p>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-beige-200">
                        <button type="button" @click="createModal = false" class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950">Batal</button>
                        <button type="submit" class="min-h-11 px-5 py-2 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950">Simpan Item</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Edit Item Stok --}}
        <div x-cloak x-show="editModal" role="dialog" aria-modal="true" aria-labelledby="edit-stock-title"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60">
            <div class="bg-surface rounded-modal max-w-lg w-[92%] sm:w-full p-6 sm:p-7 shadow-modal border border-beige-200 space-y-4 max-h-[90vh] overflow-y-auto" @click.away="editModal = false">
                <div class="flex items-center justify-between border-b border-beige-200 pb-3">
                    <h2 id="edit-stock-title" class="font-heading text-lg font-semibold text-coffee-950">Edit Item Stok</h2>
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
                    <input type="hidden" name="_admin_stock_form" value="edit">
                    <input type="hidden" name="_edit_action" :value="editAction">
                    <input type="hidden" name="_current_stock_label" :value="editCurrentStockLabel">

                    <div class="p-3 rounded-input bg-cream-100 border border-beige-200 flex items-center justify-between text-xs">
                        <span class="text-ink-secondary">Stok tercatat saat ini (readonly)</span>
                        <span class="font-semibold text-coffee-950 tabular-nums" x-text="editCurrentStockLabel"></span>
                    </div>

                    <div>
                        <label for="edit_stock_name" class="block text-xs font-semibold text-coffee-950 mb-1.5">Nama Item Stok <span class="text-danger">*</span></label>
                        <input id="edit_stock_name" type="text" name="name" x-model="editName" required
                               class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="edit_stock_type" class="block text-xs font-semibold text-coffee-950 mb-1.5">Tipe <span class="text-danger">*</span></label>
                            <select id="edit_stock_type" name="type" x-model="editType" required
                                    class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                                <option value="bahan">Bahan Baku</option>
                                <option value="kemasan">Kemasan</option>
                                <option value="jadi">Produk Jadi (1:1)</option>
                            </select>
                        </div>

                        <div>
                            <label for="edit_stock_unit" class="block text-xs font-semibold text-coffee-950 mb-1.5">Satuan Pakai Terkecil <span class="text-danger">*</span></label>
                            <select id="edit_stock_unit" name="unit" x-model="editUnit" required
                                    class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                                <option value="gram">gram</option>
                                <option value="ml">ml</option>
                                <option value="pcs">pcs</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="edit_stock_min" class="block text-xs font-semibold text-coffee-950 mb-1.5">Stok Minimum <span class="text-danger">*</span></label>
                            <input id="edit_stock_min" type="number" step="0.01" min="0" name="min_stock" x-model="editMinStock" required
                                   class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink tabular-nums border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        </div>

                        <div>
                            <label for="edit_stock_cost" class="block text-xs font-semibold text-coffee-950 mb-1.5">Harga / Satuan (Rp) <span class="text-danger">*</span></label>
                            <input id="edit_stock_cost" type="number" min="0" name="last_purchase_cost" x-model="editLastCost" required
                                   class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink tabular-nums border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-beige-200">
                        <button type="button" @click="editModal = false" class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950">Batal</button>
                        <button type="submit" class="min-h-11 px-5 py-2 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Konfirmasi Hapus Item Stok --}}
        <div x-cloak x-show="deleteModal" role="dialog" aria-modal="true" aria-labelledby="delete-stock-title"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60">
            <div class="bg-surface rounded-modal max-w-md w-[92%] sm:w-full max-h-[90vh] overflow-y-auto p-6 sm:p-7 shadow-modal border border-beige-200 space-y-4" @click.away="deleteModal = false">
                <h2 id="delete-stock-title" class="font-heading text-lg font-semibold text-coffee-950">Hapus Item Stok</h2>
                <p class="text-xs leading-relaxed text-ink-secondary">
                    Item <span class="font-semibold text-coffee-950" x-text="deleteName"></span> akan dihapus (soft delete). Item yang masih terhubung ke resep atau produk jadi aktif tidak dapat dihapus.
                </p>
                <form :action="deleteAction" method="POST" class="flex items-center justify-end gap-2 pt-2 border-t border-beige-200">
                    @csrf
                    @method('DELETE')
                    <button type="button" @click="deleteModal = false" class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950">Batal</button>
                    <button type="submit" class="min-h-11 px-5 py-2 rounded-full bg-danger text-surface text-xs font-semibold hover:opacity-90">Hapus Item</button>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>
