<x-admin-layout>
    <x-slot:title>Kategori Menu - Admin JelangPulang</x-slot:title>

    <div x-data="{
            createModal: {{ old('_admin_category_form') === 'create' ? 'true' : 'false' }},
            editModal: {{ old('_admin_category_form') === 'edit' ? 'true' : 'false' }},
            deleteModal: false,
            editAction: @js(old('_edit_action', '')),
            editName: @js(old('name', '')),
            editSortOrder: @js(old('sort_order', 0)),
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

            openEdit(actionUrl, category) {
                this.editAction = actionUrl;
                this.editName = category.name || '';
                this.editSortOrder = category.sort_order ?? 0;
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
            <h1 class="font-heading text-2xl sm:text-3xl font-bold text-coffee-950 tracking-tight">Kategori Menu</h1>
            <p class="text-sm text-ink-secondary mt-1">
                Atur pengelompokan menu, urutan tampil di katalog, serta status aktif kategori.
            </p>
        </div>

        @if($errors->any() && old('_admin_category_form'))
            <div role="alert" class="p-4 rounded-card bg-danger text-surface text-xs space-y-1">
                <p class="font-semibold text-sm">Data kategori belum valid</p>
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
                    'active' => 'Aktif (' . $counts['active'] . ')',
                    'inactive' => 'Nonaktif (' . $counts['inactive'] . ')',
                ] as $key => $label)
                    <a href="{{ route('admin.categories', ['status' => $key, 'search' => $search]) }}"
                       class="min-h-11 inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold transition-colors tabular-nums {{ $status === $key ? 'bg-coffee-800 text-surface' : 'bg-cream-100 text-ink-secondary hover:bg-beige-200 hover:text-coffee-950' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form action="{{ route('admin.categories') }}" method="GET" data-live-search class="flex flex-col sm:flex-row sm:items-center gap-3 pt-3.5 border-t border-beige-200">
                <input type="hidden" name="status" value="{{ $status }}">
                <div class="flex-1 min-w-0 relative flex items-center">
                    <label for="categories-search" class="sr-only">Cari nama kategori</label>
                    <svg class="w-4 h-4 absolute left-3.5 text-ink-secondary pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                    <input id="categories-search" type="text" name="search" value="{{ $search }}"
                           placeholder="Cari nama atau slug kategori..."
                           class="w-full min-h-11 pl-10 pr-4 py-2.5 rounded-input bg-surface text-sm text-ink placeholder:text-ink-secondary border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button type="submit" class="min-h-11 px-6 py-2.5 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 transition-colors">
                        Terapkan
                    </button>
                    <span data-live-results="reset" class="contents">
                        @if($search !== '' || $status !== 'all')
                            <a href="{{ route('admin.categories') }}" class="min-h-11 px-4 py-2.5 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950 hover:bg-beige-200 inline-flex items-center">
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
                    <h2 class="text-sm font-semibold text-coffee-950">Daftar Kategori</h2>
                    <span class="px-2 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-[11px] font-medium text-ink-secondary tabular-nums">
                        {{ $categories->total() }} kategori
                    </span>
                </div>
                <button type="button"
                        @click="createModal = true"
                        class="min-h-11 px-4 py-2 rounded-full bg-coffee-800 text-surface hover:bg-coffee-950 transition-colors inline-flex items-center justify-center gap-2 text-xs font-semibold shrink-0">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14" />
                        <path d="M12 5v14" />
                    </svg>
                    <span>Tambah Kategori</span>
                </button>
            </div>

            @if($categories->isEmpty())
                <div class="p-10 text-center text-xs text-ink-secondary">
                    Tidak ada kategori menu yang sesuai dengan filter saat ini.
                </div>
            @else
                <div class="overflow-x-auto" @scroll="closeMenu()">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-beige-200 bg-cream-100 text-ink-secondary font-semibold">
                            <tr>
                                <th class="pl-5 sm:pl-6 pr-3.5 py-3.5 whitespace-nowrap">Urutan</th>
                                <th class="px-3.5 py-3.5 whitespace-nowrap">Nama Kategori</th>
                                <th class="px-3.5 py-3.5 whitespace-nowrap">Slug</th>
                                <th class="px-3.5 py-3.5 text-center whitespace-nowrap">Jumlah Produk</th>
                                <th class="px-3.5 py-3.5 text-center whitespace-nowrap">Status</th>
                                <th class="pl-3.5 pr-5 sm:pr-6 py-3.5 text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-beige-200">
                            @foreach($categories as $category)
                                <tr class="hover:bg-cream-100/60">
                                    <td class="pl-5 sm:pl-6 pr-3.5 py-3.5 font-semibold text-coffee-950 tabular-nums whitespace-nowrap">
                                        #{{ $category->sort_order }}
                                    </td>
                                    <td class="px-3.5 py-3.5 font-semibold text-ink whitespace-nowrap">
                                        {{ $category->name }}
                                    </td>
                                    <td class="px-3.5 py-3.5 text-ink-secondary whitespace-nowrap">
                                        {{ $category->slug }}
                                    </td>
                                    <td class="px-3.5 py-3.5 text-center tabular-nums whitespace-nowrap">
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full bg-cream-100 border border-beige-200 font-medium text-coffee-950">
                                            {{ $category->products_count }} menu
                                        </span>
                                    </td>
                                    <td class="px-3.5 py-3.5 text-center whitespace-nowrap">
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $category->is_active ? 'bg-success text-surface' : 'bg-danger text-surface' }}">
                                            {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="pl-3.5 pr-5 sm:pr-6 py-3.5 text-right whitespace-nowrap">
                                        <div class="inline-block text-left"
                                             @click.outside="if (activeMenu === {{ $category->id }}) closeMenu()">
                                            <button type="button"
                                                    @click="toggleMenu({{ $category->id }}, $event.currentTarget)"
                                                    :aria-expanded="(activeMenu === {{ $category->id }}).toString()"
                                                    aria-haspopup="true"
                                                    aria-label="Aksi untuk {{ $category->name }}"
                                                    class="w-11 h-11 rounded-input bg-cream-100 border border-beige-200 text-coffee-950 hover:bg-beige-200 inline-flex items-center justify-center transition-colors">
                                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <circle cx="12" cy="5" r="1" />
                                                    <circle cx="12" cy="12" r="1" />
                                                    <circle cx="12" cy="19" r="1" />
                                                </svg>
                                            </button>

                                            <div x-show="activeMenu === {{ $category->id }}"
                                                 x-cloak
                                                 x-transition.opacity.duration.100ms
                                                 :style="menuStyle"
                                                 role="menu"
                                                 class="fixed z-50 w-44 rounded-card bg-surface border border-beige-200 shadow-lg py-1 text-left text-xs">
                                                <button type="button"
                                                        role="menuitem"
                                                        @click="closeMenu(); openEdit('{{ route('admin.categories.update', $category) }}', {{ \Illuminate\Support\Js::encode(['name' => $category->name, 'sort_order' => $category->sort_order]) }})"
                                                        class="w-full min-h-11 px-3.5 py-2 text-left text-coffee-950 hover:bg-cream-100 transition-colors font-medium flex items-center gap-2">
                                                    Edit Data
                                                </button>
                                                <form action="{{ route('admin.categories.toggle_status', $category) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            role="menuitem"
                                                            class="w-full min-h-11 px-3.5 py-2 text-left text-coffee-950 hover:bg-cream-100 transition-colors font-medium flex items-center gap-2">
                                                        {{ $category->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </form>
                                                <div class="my-1 border-t border-beige-200"></div>
                                                <button type="button"
                                                        role="menuitem"
                                                        @click="closeMenu(); openDelete('{{ route('admin.categories.destroy', $category) }}', {{ \Illuminate\Support\Js::from($category->name) }})"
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

                {{ $categories->links('vendor.pagination.admin') }}
            @endif
        </div>

        {{-- Modal Tambah Kategori --}}
        <div x-cloak x-show="createModal" role="dialog" aria-modal="true" aria-labelledby="create-category-title"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60">
            <div class="bg-surface rounded-modal max-w-md w-[92%] sm:w-full max-h-[90vh] overflow-y-auto p-6 sm:p-7 shadow-modal border border-beige-200 space-y-4" @click.away="createModal = false">
                <div class="flex items-center justify-between border-b border-beige-200 pb-3">
                    <h2 id="create-category-title" class="font-heading text-lg font-semibold text-coffee-950">Tambah Kategori Menu</h2>
                    <button type="button" @click="createModal = false" aria-label="Tutup modal" class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full text-ink-secondary hover:bg-cream-100">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>

                <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_admin_category_form" value="create">

                    <div>
                        <label for="create_cat_name" class="block text-xs font-semibold text-coffee-950 mb-1.5">Nama Kategori <span class="text-danger">*</span></label>
                        <input id="create_cat_name" type="text" name="name" value="{{ old('_admin_category_form') === 'create' ? old('name') : '' }}" required
                               placeholder="Contoh: Signature Jelang Pulang"
                               class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                    </div>

                    <div>
                        <label for="create_cat_sort" class="block text-xs font-semibold text-coffee-950 mb-1.5">Urutan Tampil <span class="text-danger">*</span></label>
                        <input id="create_cat_sort" type="number" min="0" max="999" name="sort_order" value="{{ old('_admin_category_form') === 'create' ? old('sort_order', 1) : 1 }}" required
                               class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink tabular-nums border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                    </div>

                    <label class="inline-flex items-center gap-2.5 text-xs font-medium text-ink min-h-11">
                        <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded border-beige-300 text-coffee-800 focus:ring-coffee-800">
                        <span>Aktifkan kategori langsung di katalog</span>
                    </label>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-beige-200">
                        <button type="button" @click="createModal = false" class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950">Batal</button>
                        <button type="submit" class="min-h-11 px-5 py-2 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950">Simpan Kategori</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Edit Kategori --}}
        <div x-cloak x-show="editModal" role="dialog" aria-modal="true" aria-labelledby="edit-category-title"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60">
            <div class="bg-surface rounded-modal max-w-md w-[92%] sm:w-full max-h-[90vh] overflow-y-auto p-6 sm:p-7 shadow-modal border border-beige-200 space-y-4" @click.away="editModal = false">
                <div class="flex items-center justify-between border-b border-beige-200 pb-3">
                    <h2 id="edit-category-title" class="font-heading text-lg font-semibold text-coffee-950">Edit Kategori Menu</h2>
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
                    <input type="hidden" name="_admin_category_form" value="edit">
                    <input type="hidden" name="_edit_action" :value="editAction">

                    <div>
                        <label for="edit_cat_name" class="block text-xs font-semibold text-coffee-950 mb-1.5">Nama Kategori <span class="text-danger">*</span></label>
                        <input id="edit_cat_name" type="text" name="name" x-model="editName" required
                               class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                    </div>

                    <div>
                        <label for="edit_cat_sort" class="block text-xs font-semibold text-coffee-950 mb-1.5">Urutan Tampil <span class="text-danger">*</span></label>
                        <input id="edit_cat_sort" type="number" min="0" max="999" name="sort_order" x-model="editSortOrder" required
                               class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink tabular-nums border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-beige-200">
                        <button type="button" @click="editModal = false" class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950">Batal</button>
                        <button type="submit" class="min-h-11 px-5 py-2 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Konfirmasi Hapus Kategori --}}
        <div x-cloak x-show="deleteModal" role="dialog" aria-modal="true" aria-labelledby="delete-category-title"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60">
            <div class="bg-surface rounded-modal max-w-md w-[92%] sm:w-full max-h-[90vh] overflow-y-auto p-6 sm:p-7 shadow-modal border border-beige-200 space-y-4" @click.away="deleteModal = false">
                <h2 id="delete-category-title" class="font-heading text-lg font-semibold text-coffee-950">Hapus Kategori</h2>
                <p class="text-xs leading-relaxed text-ink-secondary">
                    Kategori <span class="font-semibold text-coffee-950" x-text="deleteName"></span> akan dihapus (soft delete). Kategori yang masih memiliki produk aktif tidak dapat dihapus.
                </p>
                <form :action="deleteAction" method="POST" class="flex items-center justify-end gap-2 pt-2 border-t border-beige-200">
                    @csrf
                    @method('DELETE')
                    <button type="button" @click="deleteModal = false" class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950">Batal</button>
                    <button type="submit" class="min-h-11 px-5 py-2 rounded-full bg-danger text-surface text-xs font-semibold hover:opacity-90">Hapus Kategori</button>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>
