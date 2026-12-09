<x-customer-layout>
    <x-slot:title>Katalog Menu - JelangPulang</x-slot:title>

    @php
        $cartService = app(\App\Services\CartService::class);
        $activeCategoryName = $selectedCat === 'all'
            ? 'Semua Menu'
            : ($categories->firstWhere('slug', $selectedCat)?->name ?? 'Kategori');
    @endphp
    <div x-data="catalogApp()"
         @keydown.escape.window="if (modalOpen) closeModal(); if (categoryDrawerOpen) closeCategoryDrawer();"
         :class="cartCount > 0 ? 'pb-32 md:pb-24' : ''"
         class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">

        @if($errors->any())
            <div role="alert" class="mb-6 p-4 rounded-card bg-danger text-surface flex items-start gap-3">
                <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" x2="12" y1="8" y2="12" />
                    <line x1="12" x2="12.01" y1="16" y2="16" />
                </svg>
                <div class="text-sm space-y-1">
                    <p class="font-semibold">Pesanan belum dapat ditambahkan</p>
                    <ul class="list-disc list-inside text-xs space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-4 sm:mb-6 lg:mb-8">
            <div>
                <h1 class="font-heading text-2xl sm:text-3xl lg:text-4xl font-semibold text-coffee-950 tracking-tight leading-tight">
                    Katalog Seduhan &amp; Cerita
                </h1>
                <p class="text-sm text-ink-secondary mt-1.5">
                    Pilih teman jedamu sore ini sebelum perjalanan kembali ke rumah.
                </p>
            </div>

            <form method="GET" action="{{ route('catalog.index') }}" data-live-search class="hidden sm:block w-full md:w-80">
                <input type="hidden" name="kategori" value="{{ $selectedCat }}">
                <label class="relative block">
                    <span class="sr-only">Cari nama kopi atau camilan</span>
                    <svg class="w-4 h-4 text-ink-secondary absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama kopi atau camilan..."
                        class="w-full min-h-11 pl-10 pr-4 py-2.5 rounded-full bg-surface text-ink placeholder:text-ink-secondary text-sm border border-beige-200 focus:border-coffee-800 focus-visible:outline-2 focus-visible:outline-coffee-800 transition-colors motion-reduce:transition-none">
                </label>
            </form>
        </div>

        {{-- Mobile sticky toolbar (< 640px): tombol Drawer Kategori Kiri + pencarian --}}
        <div class="sm:hidden sticky top-20 z-30 -mx-4 px-4 py-2.5 mb-4 bg-cream-100/95 backdrop-blur-sm border-y border-beige-200 flex items-center gap-2">
            <button type="button"
                    x-ref="categoryDrawerBtn"
                    @click="openCategoryDrawer()"
                    :aria-expanded="categoryDrawerOpen.toString()"
                    aria-controls="mobile-category-drawer"
                    aria-label="Pilih kategori menu"
                    class="min-h-11 max-w-[46%] shrink-0 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 active:bg-coffee-950 transition-colors motion-reduce:transition-none">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="4" x2="20" y1="6" y2="6" />
                    <line x1="4" x2="14" y1="12" y2="12" />
                    <line x1="4" x2="10" y1="18" y2="18" />
                </svg>
                <span data-live-results="catalog-active-cat" class="truncate">{{ $activeCategoryName }}</span>
                <svg class="w-3.5 h-3.5 shrink-0 opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m9 18 6-6-6-6" />
                </svg>
            </button>

            <form method="GET" action="{{ route('catalog.index') }}" data-live-search class="flex-1 min-w-0">
                <input type="hidden" name="kategori" value="{{ $selectedCat }}">
                <label class="relative block">
                    <span class="sr-only">Cari nama kopi atau camilan</span>
                    <svg class="w-4 h-4 text-ink-secondary absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari menu..."
                        class="w-full min-h-11 pl-9 pr-3 py-2 rounded-full bg-surface text-ink placeholder:text-ink-secondary text-sm border border-beige-200 focus:border-coffee-800 focus-visible:outline-2 focus-visible:outline-coffee-800 transition-colors motion-reduce:transition-none">
                </label>
            </form>
        </div>

        {{-- Tablet category chips (640px - 1023px) --}}
        <nav data-live-results="catalog-nav-tablet" aria-label="Filter kategori menu" class="hidden sm:flex lg:hidden items-center gap-2 overflow-x-auto pb-3 mb-6">
            <a href="{{ route('catalog.index', ['kategori' => 'all', 'q' => request('q')]) }}"
               @if($selectedCat === 'all') aria-current="true" @endif
               class="min-h-11 inline-flex items-center px-5 py-2 rounded-full text-sm font-semibold transition-colors motion-reduce:transition-none shrink-0 {{ $selectedCat === 'all' ? 'bg-coffee-800 text-surface' : 'bg-beige-200 text-coffee-950 hover:bg-beige-300' }}">
                Semua Menu
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('catalog.index', ['kategori' => $cat->slug, 'q' => request('q')]) }}"
                   @if($selectedCat === $cat->slug) aria-current="true" @endif
                   class="min-h-11 inline-flex items-center px-5 py-2 rounded-full text-sm font-semibold transition-colors motion-reduce:transition-none shrink-0 {{ $selectedCat === $cat->slug ? 'bg-coffee-800 text-surface' : 'bg-beige-200 text-coffee-950 hover:bg-beige-300' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </nav>

        <div class="lg:grid lg:grid-cols-12 lg:gap-8 lg:items-start">
            {{-- Sticky desktop sidebar filter --}}
            <aside class="hidden lg:block lg:col-span-3 lg:sticky lg:top-24">
                <div data-live-results="catalog-sidebar" class="bg-surface rounded-card border border-beige-200 p-4 shadow-card space-y-3">
                    <div class="flex items-center justify-between px-2 pb-2 border-b border-beige-200">
                        <h2 class="font-heading text-base font-semibold text-coffee-950">Kategori Menu</h2>
                        @if($selectedCat !== 'all' || request('q'))
                            <a href="{{ route('catalog.index') }}" class="text-xs font-semibold text-coffee-700 hover:text-coffee-950 underline-offset-2 hover:underline">
                                Reset
                            </a>
                        @endif
                    </div>

                    <nav aria-label="Filter kategori menu desktop" class="flex flex-col gap-1">
                        <a href="{{ route('catalog.index', ['kategori' => 'all', 'q' => request('q')]) }}"
                           @if($selectedCat === 'all') aria-current="true" @endif
                           class="min-h-11 px-3.5 py-2 rounded-xl text-sm flex items-center justify-between transition-colors motion-reduce:transition-none {{ $selectedCat === 'all' ? 'bg-coffee-800 text-surface font-semibold' : 'text-ink hover:bg-cream-100 font-medium' }}">
                            <span>Semua Menu</span>
                        </a>
                        @foreach($categories as $cat)
                            <a href="{{ route('catalog.index', ['kategori' => $cat->slug, 'q' => request('q')]) }}"
                               @if($selectedCat === $cat->slug) aria-current="true" @endif
                               class="min-h-11 px-3.5 py-2 rounded-xl text-sm flex items-center justify-between transition-colors motion-reduce:transition-none {{ $selectedCat === $cat->slug ? 'bg-coffee-800 text-surface font-semibold' : 'text-ink hover:bg-cream-100 font-medium' }}">
                                <span>{{ $cat->name }}</span>
                            </a>
                        @endforeach
                    </nav>
                </div>
            </aside>

            <div data-live-results="catalog-grid" class="lg:col-span-9">
                @if($products->isEmpty())
                    <div class="text-center py-16 px-6 bg-surface rounded-card border border-beige-200 shadow-card">
                        <svg class="w-12 h-12 mx-auto text-coffee-700 mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M10 2v2" />
                            <path d="M14 2v2" />
                            <path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1" />
                            <path d="M6 2v2" />
                        </svg>
                        <h2 class="font-heading text-xl font-semibold text-coffee-950">Menu tidak ditemukan</h2>
                        <p class="text-sm text-ink-secondary mt-1 max-w-md mx-auto">
                            @if(request('q'))
                                Tidak ada menu yang cocok untuk pencarian "{{ request('q') }}". Coba kata kunci lain atau tampilkan semua menu.
                            @else
                                Belum ada menu aktif pada kategori ini. Pilih kategori lain untuk melihat pilihan yang tersedia.
                            @endif
                        </p>
                        <a href="{{ route('catalog.index') }}" class="inline-flex items-center justify-center min-h-11 mt-5 px-6 py-2.5 rounded-full bg-coffee-800 text-surface text-sm font-semibold hover:bg-coffee-950 transition-colors motion-reduce:transition-none">
                            Tampilkan semua menu
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-5">
                        @foreach($products as $product)
                            <article class="rounded-card p-3 sm:p-4 shadow-card border flex flex-row sm:flex-col items-stretch gap-3 sm:gap-0 sm:justify-between transition-colors motion-reduce:transition-none {{ $product->is_featured ? 'bg-beige-200/45 border-coffee-700/60' : 'bg-surface border-beige-200' }}">
                                <div class="relative w-24 h-24 sm:w-full sm:h-auto sm:aspect-square shrink-0 overflow-hidden rounded-xl bg-cream-100 border border-beige-200 sm:mb-3.5">
                                    @if($product->photo)
                                        <img src="{{ asset($product->photo) }}"
                                             alt="{{ $product->name }}"
                                             width="800"
                                             height="800"
                                             decoding="async"
                                             @if($loop->index < 3) fetchpriority="high" @else loading="lazy" @endif
                                             class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-coffee-700/60" aria-hidden="true">
                                            <svg class="w-8 h-8 sm:w-10 sm:h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M10 2v2" />
                                                <path d="M14 2v2" />
                                                <path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1" />
                                                <path d="M6 2v2" />
                                            </svg>
                                        </div>
                                    @endif

                                    <span class="hidden sm:inline-flex absolute top-2.5 left-2.5 px-2.5 py-1 rounded-full bg-surface border border-beige-200 text-coffee-950 text-[11px] font-medium">
                                        {{ $product->category->name }}
                                    </span>

                                    @if($product->is_featured)
                                        <span class="hidden sm:inline-flex absolute top-2.5 right-2.5 px-2.5 py-1 rounded-full bg-warning text-ink text-[11px] font-semibold">
                                            Favorit
                                        </span>
                                    @endif
                                </div>

                                <div class="flex-1 min-w-0 flex flex-col justify-between gap-2 sm:gap-0">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-1.5 mb-0.5 sm:hidden">
                                            <span class="text-[11px] font-medium text-coffee-700">{{ $product->category->name }}</span>
                                            @if($product->is_featured)
                                                <span class="px-2 py-0.5 rounded-full bg-warning text-ink text-[10px] font-semibold">Favorit</span>
                                            @endif
                                        </div>

                                        <h2 class="font-heading text-base sm:text-lg font-semibold text-coffee-950 leading-snug">
                                            {{ $product->name }}
                                        </h2>
                                        <p class="text-xs text-ink-secondary mt-0.5 sm:mt-1 leading-relaxed line-clamp-2">
                                            {{ $product->description }}
                                        </p>

                                        @if($product->has_hot || $product->has_ice)
                                            <p class="text-[11px] font-medium text-coffee-700 mt-1 sm:mt-2">
                                                @if($product->has_ice && $product->has_hot)
                                                    Tersedia: Hot / Ice
                                                @elseif($product->has_ice)
                                                    Tersedia: Ice
                                                @else
                                                    Tersedia: Hot
                                                @endif
                                            </p>
                                        @endif
                                    </div>

                                    <div class="pt-1 sm:mt-4 sm:pt-3.5 sm:border-t sm:border-beige-200 flex items-center justify-between gap-2">
                                        <span class="font-body text-sm sm:text-base font-semibold text-coffee-800 tabular-nums">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </span>

                                        @php
                                            $isCustomizable = ($product->category?->slug !== 'camilan')
                                                && ($product->has_hot || $product->has_ice || $product->type === 'racikan' || $product->addOns->isNotEmpty());
                                        @endphp

                                        @if($isCustomizable)
                                            <button type="button" @click="openModal({{ json_encode($product) }})"
                                                class="min-h-11 px-3.5 sm:px-4 py-2 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 active:bg-coffee-950 transition-colors motion-reduce:transition-none inline-flex items-center gap-1.5 shrink-0">
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M5 12h14" />
                                                    <path d="M12 5v14" />
                                                </svg>
                                                <span>Tambah</span>
                                            </button>
                                        @else
                                            <button type="button"
                                                @click="quickAdd({{ $product->id }})"
                                                :disabled="addingId === {{ $product->id }}"
                                                class="min-h-11 px-3.5 sm:px-4 py-2 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 active:bg-coffee-950 disabled:opacity-70 transition-colors motion-reduce:transition-none inline-flex items-center gap-1.5 shrink-0">
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M5 12h14" />
                                                    <path d="M12 5v14" />
                                                </svg>
                                                <span x-text="addingId === {{ $product->id }} ? 'Menambah...' : 'Tambah'">Tambah</span>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Mobile Left Category Drawer (< 640px) --}}
        <div x-show="categoryDrawerOpen"
             x-cloak
             id="mobile-category-drawer"
             role="dialog"
             aria-modal="true"
             aria-labelledby="mobile-category-drawer-title"
             class="fixed inset-0 z-50 sm:hidden flex">
            <div @click="closeCategoryDrawer()"
                 x-show="categoryDrawerOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-coffee-950/55"></div>

            <aside x-show="categoryDrawerOpen"
                   x-transition:enter="transition ease-out duration-200 transform"
                   x-transition:enter-start="-translate-x-full"
                   x-transition:enter-end="translate-x-0"
                   x-transition:leave="transition ease-in duration-150 transform"
                   x-transition:leave-start="translate-x-0"
                   x-transition:leave-end="-translate-x-full"
                   class="relative z-10 w-72 max-w-[82vw] h-full bg-surface border-r border-beige-200 shadow-modal flex flex-col">
                <div class="px-4 py-3.5 border-b border-beige-200 bg-cream-100 flex items-center justify-between gap-2">
                    <div>
                        <h2 id="mobile-category-drawer-title" class="font-heading text-base font-semibold text-coffee-950">Kategori Menu</h2>
                        @if($selectedCat !== 'all' || request('q'))
                            <a href="{{ route('catalog.index') }}" @click="categoryDrawerOpen = false" class="text-xs font-semibold text-coffee-700 hover:text-coffee-950 underline-offset-2 hover:underline">
                                Reset Filter
                            </a>
                        @endif
                    </div>
                    <button type="button"
                            x-ref="categoryCloseBtn"
                            @click="closeCategoryDrawer()"
                            aria-label="Tutup daftar kategori"
                            class="min-h-11 min-w-11 rounded-full bg-surface border border-beige-200 inline-flex items-center justify-center text-ink hover:bg-beige-200 transition-colors motion-reduce:transition-none">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>

                <nav data-live-results="catalog-nav-mobile" aria-label="Pilih kategori menu" class="flex-1 overflow-y-auto p-3.5 flex flex-col gap-1.5">
                    <a href="{{ route('catalog.index', ['kategori' => 'all', 'q' => request('q')]) }}"
                       @if($selectedCat === 'all') aria-current="true" @endif
                       @click="categoryDrawerOpen = false"
                       class="min-h-11 px-3.5 py-2.5 rounded-xl text-sm flex items-center justify-between transition-colors motion-reduce:transition-none {{ $selectedCat === 'all' ? 'bg-coffee-800 text-surface font-semibold' : 'text-ink hover:bg-cream-100 font-medium' }}">
                        <span>Semua Menu</span>
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('catalog.index', ['kategori' => $cat->slug, 'q' => request('q')]) }}"
                           @if($selectedCat === $cat->slug) aria-current="true" @endif
                           @click="categoryDrawerOpen = false"
                           class="min-h-11 px-3.5 py-2.5 rounded-xl text-sm flex items-center justify-between transition-colors motion-reduce:transition-none {{ $selectedCat === $cat->slug ? 'bg-coffee-800 text-surface font-semibold' : 'text-ink hover:bg-cream-100 font-medium' }}">
                            <span>{{ $cat->name }}</span>
                        </a>
                    @endforeach
                </nav>
            </aside>
        </div>

        <div x-show="modalOpen"
             x-cloak
             role="dialog"
             aria-modal="true"
             aria-labelledby="modal-product-title"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/50"
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">

            <div @click.away="closeModal()" class="bg-surface w-[92%] sm:w-full max-w-lg rounded-modal shadow-modal border border-beige-200 overflow-hidden flex flex-col max-h-[90vh]">
                <div class="p-5 border-b border-beige-200 flex items-start justify-between gap-3 bg-cream-100">
                    <div class="flex items-start gap-3.5 min-w-0">
                        <template x-if="selectedProduct?.photo">
                            <img :src="'/' + selectedProduct.photo"
                                 :alt="selectedProduct?.name || ''"
                                 width="64"
                                 height="64"
                                 decoding="async"
                                 class="w-16 h-16 rounded-xl object-cover border border-beige-200 shrink-0">
                        </template>
                        <div class="min-w-0">
                            <span class="text-xs font-semibold text-coffee-700 block" x-text="selectedProduct?.category?.name"></span>
                            <h2 id="modal-product-title" class="font-heading text-xl sm:text-2xl font-semibold text-coffee-950 leading-tight mt-0.5" x-text="selectedProduct?.name"></h2>
                            <p class="text-xs text-ink-secondary mt-1 line-clamp-2" x-text="selectedProduct?.description"></p>
                        </div>
                    </div>
                    <button type="button"
                            x-ref="modalCloseBtn"
                            @click="closeModal()"
                            aria-label="Tutup detail produk"
                            class="w-11 h-11 shrink-0 rounded-full bg-surface border border-beige-200 inline-flex items-center justify-center text-ink hover:bg-beige-200 transition-colors motion-reduce:transition-none">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('cart.add') }}" @submit.prevent="submitOrder($event)" class="p-5 overflow-y-auto space-y-5 flex-1">
                    @csrf
                    <input type="hidden" name="product_id" :value="selectedProduct?.id">

                    <div x-cloak x-show="modalError" role="alert" class="p-3 rounded-card bg-danger text-surface text-xs font-medium flex items-start gap-2.5">
                        <svg class="w-4 h-4 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" x2="12" y1="8" y2="12" />
                            <line x1="12" x2="12.01" y1="16" y2="16" />
                        </svg>
                        <span x-text="modalError"></span>
                    </div>

                    <template x-if="selectedProduct && (selectedProduct.has_hot || selectedProduct.has_ice)">
                        <fieldset class="space-y-2">
                            <legend class="font-heading text-base font-semibold text-coffee-950 block">Pilihan Suhu</legend>
                            <div class="grid grid-cols-2 gap-3">
                                <template x-if="selectedProduct.has_ice">
                                    <label class="min-h-11 p-3 rounded-card border-2 flex items-center gap-2.5 transition-colors motion-reduce:transition-none focus-within:ring-2 focus-within:ring-coffee-800"
                                           :class="variant === 'ice' ? 'border-coffee-800 bg-cream-100 text-coffee-950 font-semibold' : 'border-beige-200 bg-surface text-ink hover:border-beige-300'">
                                        <svg class="w-5 h-5 text-coffee-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <line x1="2" x2="22" y1="12" y2="12" />
                                            <line x1="12" x2="12" y1="2" y2="22" />
                                            <path d="m20 16-4-4 4-4" />
                                            <path d="m4 8 4 4-4 4" />
                                            <path d="m16 4-4 4-4-4" />
                                            <path d="m8 20 4-4 4 4" />
                                        </svg>
                                        <span class="text-sm">Ice</span>
                                        <input type="radio" name="variant" value="ice" x-model="variant" class="sr-only">
                                    </label>
                                </template>
                                <template x-if="selectedProduct.has_hot">
                                    <label class="min-h-11 p-3 rounded-card border-2 flex items-center gap-2.5 transition-colors motion-reduce:transition-none focus-within:ring-2 focus-within:ring-coffee-800"
                                           :class="variant === 'hot' ? 'border-coffee-800 bg-cream-100 text-coffee-950 font-semibold' : 'border-beige-200 bg-surface text-ink hover:border-beige-300'">
                                        <svg class="w-5 h-5 text-coffee-800 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M10 2v2" />
                                            <path d="M14 2v2" />
                                            <path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1" />
                                            <path d="M6 2v2" />
                                        </svg>
                                        <span class="text-sm">Hot</span>
                                        <input type="radio" name="variant" value="hot" x-model="variant" class="sr-only">
                                    </label>
                                </template>
                            </div>
                        </fieldset>
                    </template>

                    <template x-if="selectedProduct && selectedProduct.type === 'racikan'">
                        <fieldset class="space-y-2">
                            <legend class="font-heading text-base font-semibold text-coffee-950 block">Tingkat Manis</legend>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                <label class="min-h-11 p-2.5 rounded-input border flex items-center justify-center text-center transition-colors motion-reduce:transition-none focus-within:ring-2 focus-within:ring-coffee-800"
                                       :class="sweetness === 'no_sugar' ? 'border-coffee-800 bg-cream-100 text-coffee-950 font-semibold' : 'border-beige-200 bg-surface text-ink hover:border-beige-300'">
                                    <input type="radio" name="sweetness" value="no_sugar" x-model="sweetness" class="sr-only">
                                    <span class="text-xs">No Sugar</span>
                                </label>
                                <label class="min-h-11 p-2.5 rounded-input border flex items-center justify-center text-center transition-colors motion-reduce:transition-none focus-within:ring-2 focus-within:ring-coffee-800"
                                       :class="sweetness === 'less_sugar' ? 'border-coffee-800 bg-cream-100 text-coffee-950 font-semibold' : 'border-beige-200 bg-surface text-ink hover:border-beige-300'">
                                    <input type="radio" name="sweetness" value="less_sugar" x-model="sweetness" class="sr-only">
                                    <span class="text-xs">Less Sugar</span>
                                </label>
                                <label class="min-h-11 p-2.5 rounded-input border flex items-center justify-center text-center transition-colors motion-reduce:transition-none focus-within:ring-2 focus-within:ring-coffee-800"
                                       :class="sweetness === 'normal' ? 'border-coffee-800 bg-cream-100 text-coffee-950 font-semibold' : 'border-beige-200 bg-surface text-ink hover:border-beige-300'">
                                    <input type="radio" name="sweetness" value="normal" x-model="sweetness" class="sr-only">
                                    <span class="text-xs">Normal</span>
                                </label>
                            </div>
                        </fieldset>
                    </template>

                    <template x-if="selectedProduct && selectedProduct.type === 'racikan' && variant === 'ice'">
                        <fieldset class="space-y-2">
                            <legend class="font-heading text-base font-semibold text-coffee-950 block">Pilihan Es</legend>
                            <div class="grid grid-cols-2 gap-2">
                                <label class="min-h-11 p-2.5 rounded-input border flex items-center justify-center text-center transition-colors motion-reduce:transition-none focus-within:ring-2 focus-within:ring-coffee-800"
                                       :class="iceLevel === 'normal_ice' ? 'border-coffee-800 bg-cream-100 text-coffee-950 font-semibold' : 'border-beige-200 bg-surface text-ink hover:border-beige-300'">
                                    <input type="radio" name="ice_level" value="normal_ice" x-model="iceLevel" class="sr-only">
                                    <span class="text-xs">Normal Ice</span>
                                </label>
                                <label class="min-h-11 p-2.5 rounded-input border flex items-center justify-center text-center transition-colors motion-reduce:transition-none focus-within:ring-2 focus-within:ring-coffee-800"
                                       :class="iceLevel === 'less_ice' ? 'border-coffee-800 bg-cream-100 text-coffee-950 font-semibold' : 'border-beige-200 bg-surface text-ink hover:border-beige-300'">
                                    <input type="radio" name="ice_level" value="less_ice" x-model="iceLevel" class="sr-only">
                                    <span class="text-xs">Less Ice</span>
                                </label>
                            </div>
                        </fieldset>
                    </template>

                    <template x-if="selectedProduct && selectedProduct.add_ons && selectedProduct.add_ons.length > 0">
                        <fieldset class="space-y-2">
                            <legend class="font-heading text-base font-semibold text-coffee-950 block">Pilihan Tambahan (Add-On)</legend>
                            <div class="space-y-2">
                                <template x-for="addon in selectedProduct.add_ons" :key="addon.id">
                                    <label class="min-h-11 flex items-center justify-between p-3 rounded-card bg-cream-100 border border-beige-200 hover:bg-beige-200/60 transition-colors motion-reduce:transition-none">
                                        <span class="flex items-center gap-3">
                                            <input type="checkbox" name="add_ons[]" :value="addon.id" x-model="selectedAddons"
                                                   class="w-4 h-4 rounded accent-coffee-800">
                                            <span class="text-sm font-medium text-ink" x-text="addon.name"></span>
                                        </span>
                                        <span class="font-body text-sm font-semibold text-coffee-700 tabular-nums" x-text="'+ Rp ' + addon.price.toLocaleString('id-ID')"></span>
                                    </label>
                                </template>
                            </div>
                        </fieldset>
                    </template>

                    <label class="block space-y-1.5">
                        <span class="font-heading text-base font-semibold text-coffee-950 block">Catatan untuk Barista</span>
                        <input type="text" name="note" x-model="note" maxlength="100" placeholder="Contoh: Kopi diaduk ya, atau pisahkan sedotan..."
                               class="w-full min-h-11 px-4 py-2.5 rounded-input bg-surface text-ink placeholder:text-ink-secondary text-sm border border-beige-200 focus:border-coffee-800 focus-visible:outline-2 focus-visible:outline-coffee-800 transition-colors motion-reduce:transition-none">
                    </label>

                    <div class="pt-4 border-t border-beige-200 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center bg-cream-100 rounded-full p-1 border border-beige-200">
                            <button type="button"
                                    @click="if (qty > 1) qty--"
                                    :disabled="qty <= 1"
                                    aria-label="Kurangi jumlah"
                                    class="w-11 h-11 rounded-full bg-surface inline-flex items-center justify-center font-semibold text-coffee-800 border border-beige-200 hover:bg-beige-200 disabled:opacity-50 transition-colors motion-reduce:transition-none">
                                -
                            </button>
                            <span class="w-10 text-center font-body text-base font-semibold text-coffee-950 tabular-nums" x-text="qty"></span>
                            <button type="button"
                                    @click="qty++"
                                    aria-label="Tambah jumlah"
                                    class="w-11 h-11 rounded-full bg-surface inline-flex items-center justify-center font-semibold text-coffee-800 border border-beige-200 hover:bg-beige-200 transition-colors motion-reduce:transition-none">
                                +
                            </button>
                            <input type="hidden" name="qty" :value="qty">
                        </div>

                        <button type="submit"
                                :disabled="submitting"
                                class="flex-1 min-h-11 py-3 px-5 rounded-full bg-coffee-800 text-surface text-sm font-semibold hover:bg-coffee-950 active:bg-coffee-950 disabled:opacity-70 transition-colors motion-reduce:transition-none inline-flex items-center justify-between gap-2">
                            <span x-text="submitting ? 'Menambahkan...' : 'Tambah Pesanan'"></span>
                            <span class="font-body text-base font-semibold text-beige-200 tabular-nums" x-text="'Rp ' + calculateTotal().toLocaleString('id-ID')"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div @if($cartService->count() === 0) x-cloak @endif
             x-show="cartCount > 0"
             class="fixed left-4 right-4 bottom-20 md:bottom-6 md:left-auto md:right-8 md:w-auto md:min-w-[360px] z-40">
            <div class="bg-coffee-950 text-surface rounded-card shadow-modal border border-coffee-700/40 px-4 py-3 flex items-center justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-xs text-beige-200 font-medium tabular-nums" x-text="cartCount + ' item dalam pesanan'">{{ $cartService->count() }} item dalam pesanan</p>
                    <p class="font-heading text-base font-semibold text-surface tabular-nums" x-text="'Rp ' + cartTotal.toLocaleString('id-ID')">Rp {{ number_format($cartService->total(), 0, ',', '.') }}</p>
                </div>
                <a href="{{ route('cart.index') }}"
                   class="min-h-11 px-5 py-2.5 rounded-full bg-surface text-coffee-950 text-sm font-semibold hover:bg-beige-200 active:bg-beige-300 transition-colors motion-reduce:transition-none shrink-0 inline-flex items-center justify-center">
                    Lihat Keranjang
                </a>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function catalogApp() {
            return {
                modalOpen: false,
                categoryDrawerOpen: false,
                submitting: false,
                addingId: null,
                addUrl: @js(route('cart.add')),
                csrfToken: @js(csrf_token()),
                selectedProduct: null,
                variant: 'ice',
                sweetness: 'normal',
                iceLevel: 'normal_ice',
                selectedAddons: [],
                qty: 1,
                note: '',
                modalError: '',
                cartCount: {{ $cartService->count() }},
                cartTotal: {{ $cartService->total() }},
                lastTrigger: null,

                openCategoryDrawer() {
                    this.categoryDrawerOpen = true;
                    this.$nextTick(() => this.$refs.categoryCloseBtn?.focus());
                },

                closeCategoryDrawer() {
                    this.categoryDrawerOpen = false;
                    this.$nextTick(() => this.$refs.categoryDrawerBtn?.focus?.());
                },

                openModal(product) {
                    this.lastTrigger = document.activeElement;
                    this.selectedProduct = product;
                    this.variant = product.has_ice ? 'ice' : 'hot';
                    this.sweetness = 'normal';
                    this.iceLevel = 'normal_ice';
                    this.selectedAddons = [];
                    this.qty = 1;
                    this.note = '';
                    this.modalError = '';
                    this.submitting = false;
                    this.modalOpen = true;
                    this.$nextTick(() => this.$refs.modalCloseBtn?.focus());
                },

                closeModal() {
                    this.modalOpen = false;
                    this.$nextTick(() => this.lastTrigger?.focus?.());
                },

                async quickAdd(productId) {
                    if (this.addingId !== null) return;
                    this.addingId = productId;

                    const formData = new FormData();
                    formData.append('_token', this.csrfToken);
                    formData.append('product_id', String(productId));
                    formData.append('qty', '1');

                    try {
                        await this.postCartAdd(
                            this.addUrl,
                            formData,
                            (errMsg) => window.dispatchEvent(new CustomEvent('toast-notify', {
                                detail: { type: 'error', message: errMsg },
                            }))
                        );
                    } finally {
                        this.addingId = null;
                    }
                },

                async submitOrder(event) {
                    if (this.submitting) return;
                    this.submitting = true;
                    this.modalError = '';

                    try {
                        const ok = await this.postCartAdd(
                            event.target.action,
                            new FormData(event.target),
                            (errMsg) => { this.modalError = errMsg; }
                        );
                        if (ok) {
                            this.closeModal();
                        }
                    } finally {
                        this.submitting = false;
                    }
                },

                async postCartAdd(url, formData, onError) {
                    try {
                        const response = await fetch(url, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: formData,
                        });

                        if (response.status === 419) {
                            onError('Sesi halaman telah berakhir. Silakan muat ulang halaman lalu coba lagi.');
                            return false;
                        }

                        const data = await response.json().catch(() => null);

                        if (!response.ok) {
                            if (data?.errors) {
                                const firstError = Object.values(data.errors).flat()[0];
                                onError(firstError || data.message || 'Pesanan belum dapat ditambahkan.');
                            } else {
                                onError(data?.message || 'Terjadi kesalahan saat menambahkan pesanan.');
                            }
                            return false;
                        }

                        this.cartCount = data.cart_count;
                        this.cartTotal = data.cart_total;

                        window.dispatchEvent(new CustomEvent('cart-updated', {
                            detail: { count: data.cart_count, total: data.cart_total },
                        }));
                        window.dispatchEvent(new CustomEvent('toast-notify', {
                            detail: { type: 'success', message: data.message },
                        }));
                        return true;
                    } catch {
                        onError('Gagal terhubung ke server. Periksa koneksi Anda lalu coba lagi.');
                        return false;
                    }
                },

                calculateTotal() {
                    if (!this.selectedProduct) return 0;
                    const base = this.selectedProduct.price;
                    let addonsTotal = 0;
                    if (this.selectedProduct.add_ons) {
                        this.selectedProduct.add_ons.forEach(a => {
                            if (this.selectedAddons.includes(a.id) || this.selectedAddons.includes(String(a.id))) {
                                addonsTotal += a.price;
                            }
                        });
                    }
                    return (base + addonsTotal) * this.qty;
                }
            };
        }
    </script>
    @endpush
</x-customer-layout>
