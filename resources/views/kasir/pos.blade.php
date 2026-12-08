<x-kasir-layout>
    <x-slot name="title">POS Transaksi Walk-in - JelangPulang</x-slot>

    @php
        $activeProductCount = $categories->sum(fn ($c) => $c->products->count());
        $posCatalogProducts = $categories->flatMap(fn ($c) => $c->products->map(fn ($p) => [
            'id' => $p->id,
            'category_id' => $c->id,
            'name' => $p->name,
            'name_lower' => mb_strtolower($p->name),
            'price' => (int) $p->price,
        ]))->values();

        $posProductLookup = $posCatalogProducts->keyBy('id');
        $initialCart = collect(old('items', []))->map(function ($item) use ($posProductLookup) {
            $product = $posProductLookup->get((int) ($item['product_id'] ?? 0));
            if (! $product) {
                return null;
            }

            return [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'variant' => $item['variant'] ?? null,
                'qty' => max(1, (int) ($item['qty'] ?? 1)),
                'note' => (string) ($item['note'] ?? ''),
            ];
        })->filter()->values();
    @endphp

    <div x-data="posApp()" class="font-body text-ink flex flex-col gap-6">
        <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="font-heading text-2xl sm:text-3xl font-semibold text-coffee-950 tracking-tight">POS Transaksi Walk-in</h1>
                <p class="text-sm text-ink-secondary mt-1">Catat pesanan pelanggan di kasir untuk pembayaran tunai atau QRIS.</p>
            </div>
            <div class="inline-flex items-center self-start sm:self-auto px-3.5 py-2 rounded-full bg-beige-200 text-coffee-950 text-xs font-semibold tabular-nums">
                {{ $activeProductCount }} Menu Aktif
            </div>
        </header>

        @if(session('success_order'))
            <div role="status" class="p-4 rounded-card bg-surface border border-success/50 shadow-card flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-start sm:items-center gap-3">
                    <div class="w-10 h-10 rounded-input bg-cream-100 border border-success/40 flex items-center justify-center shrink-0 text-success">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/>
                            <path d="M8 7h8"/>
                            <path d="M8 11h8"/>
                            <path d="M8 15h5"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="font-heading font-semibold text-base text-coffee-950">Transaksi berhasil disimpan</h2>
                        <p class="text-xs text-ink-secondary mt-0.5">
                            Nomor Pesanan: <strong class="font-semibold text-ink tabular-nums">{{ session('success_order') }}</strong>
                        </p>
                    </div>
                </div>
                <a href="{{ route('kasir.struk', session('success_order')) }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="min-h-11 px-4 py-2 rounded-full bg-success text-surface text-xs font-semibold hover:bg-coffee-800 transition-colors inline-flex items-center justify-center gap-2 shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                        <path d="M6 9V3h12v6"/>
                        <rect x="6" y="14" width="12" height="8" rx="1"/>
                    </svg>
                    <span>Cetak Struk Thermal</span>
                </a>
            </div>
        @endif

        @if($errors->any())
            <div role="alert" class="p-4 rounded-card bg-surface border border-danger/60 shadow-card flex items-start gap-3">
                <svg class="w-5 h-5 text-danger shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <div class="text-xs text-ink">
                    <h2 class="font-heading font-semibold text-sm text-danger">Transaksi belum dapat diproses</h2>
                    <ul class="list-disc pl-4 mt-1 space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Pintasan ringkasan keranjang untuk layar mobile/tablet -->
        <div x-cloak x-show="cart.length > 0" class="xl:hidden p-3.5 rounded-card bg-surface border border-beige-200 shadow-card flex items-center justify-between gap-3">
            <div>
                <p class="text-xs text-ink-secondary tabular-nums" x-text="totalItems + ' item di keranjang'"></p>
                <p class="font-body text-base font-bold text-coffee-950 tabular-nums" x-text="formatRupiah(totalCart)"></p>
            </div>
            <a href="#pos-cart-panel" class="min-h-11 px-4 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 transition-colors inline-flex items-center justify-center shrink-0">
                Lihat Keranjang
            </a>
        </div>

        <div class="grid grid-cols-12 gap-6 items-start">
            <!-- Katalog Menu POS -->
            <section aria-label="Katalog Menu POS" class="col-span-12 xl:col-span-7 flex flex-col gap-4">
                <div class="bg-surface rounded-card p-4 border border-beige-200 shadow-card">
                    <label for="pos-search" class="block text-xs font-medium text-ink-secondary mb-1.5">Cari menu atau minuman</label>
                    <div class="relative">
                        <svg class="w-4 h-4 text-ink-secondary absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.3-4.3"/>
                        </svg>
                        <input id="pos-search"
                               type="search"
                               x-model="searchQuery"
                               placeholder="Ketik nama menu..."
                               class="w-full min-h-11 pl-10 pr-11 rounded-input bg-cream-100 text-sm text-ink placeholder:text-ink-secondary border border-ink-secondary/60 focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800/20">
                        <button type="button"
                                x-cloak
                                x-show="searchQuery.length > 0"
                                @click="searchQuery = ''"
                                aria-label="Hapus kata kunci pencarian"
                                class="w-11 h-11 absolute right-0 top-1/2 -translate-y-1/2 inline-flex items-center justify-center text-ink-secondary hover:text-coffee-950 rounded-input">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M18 6 6 18"/>
                                <path d="m6 6 12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Filter Kategori -->
                <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter kategori menu">
                    <button type="button"
                            @click="activeCategory = 'all'"
                            :aria-pressed="(activeCategory === 'all').toString()"
                            :class="activeCategory === 'all' ? 'bg-coffee-800 text-surface border-coffee-800' : 'bg-surface text-coffee-950 border-beige-300 hover:bg-beige-200'"
                            class="min-h-11 px-4 rounded-full border text-xs font-semibold transition-colors">
                        Semua Menu
                    </button>
                    @foreach($categories as $category)
                        <button type="button"
                                @click="activeCategory = '{{ $category->id }}'"
                                :aria-pressed="(activeCategory === '{{ $category->id }}').toString()"
                                :class="activeCategory === '{{ $category->id }}' ? 'bg-coffee-800 text-surface border-coffee-800' : 'bg-surface text-coffee-950 border-beige-300 hover:bg-beige-200'"
                                class="min-h-11 px-4 rounded-full border text-xs font-semibold tabular-nums transition-colors">
                            {{ $category->name }} ({{ $category->products->count() }})
                        </button>
                    @endforeach
                </div>

                <!-- Grid Kartu Menu -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach($categories as $category)
                        @foreach($category->products as $product)
                            <article x-show="(activeCategory === 'all' || activeCategory === '{{ $category->id }}') && ({{ \Illuminate\Support\Js::from(mb_strtolower($product->name)) }}.includes(searchQuery.trim().toLowerCase()))"
                                     class="bg-surface rounded-card p-4 border border-beige-200 shadow-card flex flex-col justify-between gap-3">
                                <div>
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="flex-1 min-w-0">
                                            <span class="text-xs font-medium text-ink-secondary block truncate">{{ $category->name }}</span>
                                            <h2 class="font-heading text-base font-medium text-coffee-950 leading-snug mt-0.5">{{ $product->name }}</h2>
                                        </div>
                                        @if($product->is_featured)
                                            <span class="shrink-0 px-2.5 py-0.5 rounded-full bg-beige-200 text-coffee-950 text-xs font-medium">Favorit</span>
                                        @endif
                                    </div>
                                    <p class="font-body text-lg font-semibold text-coffee-800 tabular-nums mt-2">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </p>
                                </div>

                                <div class="pt-3 border-t border-beige-200">
                                    @if($product->has_hot && $product->has_ice)
                                        <div class="grid grid-cols-2 gap-2">
                                            <button type="button"
                                                    @click="addItem({{ $product->id }}, {{ \Illuminate\Support\Js::from($product->name) }}, {{ $product->price }}, 'ice')"
                                                    class="min-h-11 px-2.5 rounded-input bg-cream-100 border border-beige-300 text-coffee-950 hover:bg-coffee-800 hover:text-surface hover:border-coffee-800 transition-colors text-xs font-semibold flex items-center justify-center gap-1.5">
                                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <line x1="2" x2="22" y1="12" y2="12"/>
                                                    <line x1="12" x2="12" y1="2" y2="22"/>
                                                    <path d="m20 16-4-4 4-4"/>
                                                    <path d="m4 8 4 4-4 4"/>
                                                    <path d="m16 4-4 4-4-4"/>
                                                    <path d="m8 20 4-4 4 4"/>
                                                </svg>
                                                <span>+ Ice</span>
                                            </button>
                                            <button type="button"
                                                    @click="addItem({{ $product->id }}, {{ \Illuminate\Support\Js::from($product->name) }}, {{ $product->price }}, 'hot')"
                                                    class="min-h-11 px-2.5 rounded-input bg-cream-100 border border-beige-300 text-coffee-950 hover:bg-coffee-800 hover:text-surface hover:border-coffee-800 transition-colors text-xs font-semibold flex items-center justify-center gap-1.5">
                                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/>
                                                </svg>
                                                <span>+ Hot</span>
                                            </button>
                                        </div>
                                    @elseif($product->has_ice)
                                        <button type="button"
                                                @click="addItem({{ $product->id }}, {{ \Illuminate\Support\Js::from($product->name) }}, {{ $product->price }}, 'ice')"
                                                class="w-full min-h-11 px-3 rounded-input bg-cream-100 border border-beige-300 text-coffee-950 hover:bg-coffee-800 hover:text-surface hover:border-coffee-800 transition-colors text-xs font-semibold flex items-center justify-center gap-1.5">
                                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <line x1="2" x2="22" y1="12" y2="12"/>
                                                <line x1="12" x2="12" y1="2" y2="22"/>
                                                <path d="m20 16-4-4 4-4"/>
                                                <path d="m4 8 4 4-4 4"/>
                                                <path d="m16 4-4 4-4-4"/>
                                                <path d="m8 20 4-4 4 4"/>
                                            </svg>
                                            <span>Tambah Ice</span>
                                        </button>
                                    @elseif($product->has_hot)
                                        <button type="button"
                                                @click="addItem({{ $product->id }}, {{ \Illuminate\Support\Js::from($product->name) }}, {{ $product->price }}, 'hot')"
                                                class="w-full min-h-11 px-3 rounded-input bg-cream-100 border border-beige-300 text-coffee-950 hover:bg-coffee-800 hover:text-surface hover:border-coffee-800 transition-colors text-xs font-semibold flex items-center justify-center gap-1.5">
                                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/>
                                            </svg>
                                            <span>Tambah Hot</span>
                                        </button>
                                    @else
                                        <button type="button"
                                                @click="addItem({{ $product->id }}, {{ \Illuminate\Support\Js::from($product->name) }}, {{ $product->price }}, null)"
                                                class="w-full min-h-11 px-3 rounded-input bg-cream-100 border border-beige-300 text-coffee-950 hover:bg-coffee-800 hover:text-surface hover:border-coffee-800 transition-colors text-xs font-semibold flex items-center justify-center gap-1.5">
                                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M5 12h14"/>
                                                <path d="M12 5v14"/>
                                            </svg>
                                            <span>Tambah Pesanan</span>
                                        </button>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    @endforeach
                </div>

                <!-- Empty State Pencarian / Filter -->
                <div x-cloak x-show="!hasVisibleProducts" class="bg-surface rounded-card p-8 border border-beige-200 shadow-card text-center flex flex-col items-center gap-2">
                    <svg class="w-8 h-8 text-ink-secondary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="m21 21-4.3-4.3"/>
                        <path d="m8 8 6 6"/>
                        <path d="m14 8-6 6"/>
                    </svg>
                    <h2 class="font-heading text-base font-semibold text-coffee-950">Menu tidak ditemukan</h2>
                    <p class="text-xs text-ink-secondary max-w-sm">Tidak ada menu yang cocok dengan kategori atau kata kunci pencarian saat ini.</p>
                    <button type="button"
                            @click="resetFilters()"
                            class="mt-2 min-h-11 px-4 rounded-full bg-beige-200 text-coffee-950 hover:bg-beige-300 text-xs font-semibold transition-colors">
                        Tampilkan Semua Menu
                    </button>
                </div>
            </section>

            <!-- Keranjang & Pembayaran POS -->
            <aside id="pos-cart-panel" aria-label="Keranjang Transaksi POS" class="col-span-12 xl:col-span-5 bg-surface rounded-card p-5 border border-beige-200 shadow-card flex flex-col justify-between xl:sticky xl:top-20 xl:max-h-[calc(100vh-6rem)]">
                <form id="posCheckoutForm" action="{{ route('kasir.pos.checkout') }}" method="POST" class="flex flex-col flex-1 justify-between min-h-0">
                    @csrf

                    <div class="flex flex-col gap-4 min-h-0 flex-1">
                        <div class="border-b border-beige-200 pb-4">
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <div class="flex items-center gap-2">
                                    <svg class="w-5 h-5 text-coffee-800 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="8" cy="21" r="1"/>
                                        <circle cx="19" cy="21" r="1"/>
                                        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
                                    </svg>
                                    <h2 class="font-heading text-lg font-semibold text-coffee-950">Pesanan Baru POS</h2>
                                </div>
                                <button type="button"
                                        @click="clearCart()"
                                        x-cloak
                                        x-show="cart.length > 0"
                                        class="min-h-11 px-3 rounded-input text-xs font-semibold text-danger hover:bg-cream-100 transition-colors">
                                    Kosongkan
                                </button>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label for="pos-customer-name" class="block text-xs font-medium text-ink-secondary mb-1">Nama Pemesan</label>
                                    <input id="pos-customer-name"
                                           type="text"
                                           name="customer_name"
                                           x-model="customerName"
                                           placeholder="Pelanggan Walk-in"
                                           class="w-full min-h-11 px-3 rounded-input bg-cream-100 text-xs text-ink placeholder:text-ink-secondary border border-ink-secondary/60 focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800/20">
                                    @error('customer_name')
                                        <p class="text-xs text-danger mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="pos-order-type" class="block text-xs font-medium text-ink-secondary mb-1">Tipe Pesanan</label>
                                    <select id="pos-order-type"
                                            name="order_type"
                                            x-model="orderType"
                                            @change="if (orderType === 'takeaway') tableNo = ''"
                                            class="w-full min-h-11 px-3 rounded-input bg-cream-100 text-xs text-ink border border-ink-secondary/60 focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800/20">
                                        <option value="takeaway">Takeaway</option>
                                        <option value="dine_in">Dine-in</option>
                                    </select>
                                </div>

                                <div x-cloak x-show="orderType === 'dine_in'" class="sm:col-span-2">
                                    <label for="pos-table-no" class="block text-xs font-medium text-ink-secondary mb-1">Nomor Meja</label>
                                    <input id="pos-table-no"
                                           type="text"
                                           name="table_no"
                                           x-model="tableNo"
                                           placeholder="Contoh: 05"
                                           class="w-full min-h-11 px-3 rounded-input bg-cream-100 text-xs text-ink placeholder:text-ink-secondary border border-ink-secondary/60 focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800/20">
                                    @error('table_no')
                                        <p class="text-xs text-danger mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        @error('items')
                            <p role="alert" class="text-xs text-danger font-medium">{{ $message }}</p>
                        @enderror

                        <!-- Daftar Item di Keranjang -->
                        <div class="flex flex-col gap-3 overflow-y-auto pr-1 flex-1 min-h-0 max-h-[42vh] xl:max-h-none">
                            <template x-if="cart.length === 0">
                                <div class="py-10 px-4 text-center flex flex-col items-center justify-center gap-1.5">
                                    <svg class="w-10 h-10 text-ink-secondary mb-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M17 8h1a4 4 0 1 1 0 8h-1"/>
                                        <path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z"/>
                                        <line x1="6" x2="6" y1="2" y2="4"/>
                                        <line x1="10" x2="10" y1="2" y2="4"/>
                                        <line x1="14" x2="14" y1="2" y2="4"/>
                                    </svg>
                                    <p class="font-heading text-sm font-semibold text-coffee-950">Belum ada menu dipilih</p>
                                    <p class="text-xs text-ink-secondary">Pilih menu di sebelah kiri untuk memasukkannya ke keranjang POS.</p>
                                </div>
                            </template>

                            <template x-for="(item, index) in cart" :key="item.id + '-' + (item.variant ?? 'default')">
                                <div class="p-3 rounded-card bg-cream-100 border border-beige-200 flex flex-col gap-2.5">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="flex-1 min-w-0">
                                            <h3 class="font-heading font-medium text-sm text-coffee-950 truncate" x-text="item.name"></h3>
                                            <span class="text-xs text-ink-secondary"
                                                  x-show="item.variant"
                                                  x-text="'Varian: ' + (item.variant === 'ice' ? 'Ice' : (item.variant === 'hot' ? 'Hot' : item.variant))"></span>
                                        </div>
                                        <div class="flex items-center gap-1 shrink-0">
                                            <span class="font-body font-semibold text-sm text-coffee-950 tabular-nums" x-text="formatRupiah(item.price * item.qty)"></span>
                                            <button type="button"
                                                    @click="removeItem(index)"
                                                    :aria-label="'Hapus ' + item.name + ' dari keranjang'"
                                                    class="w-11 h-11 inline-flex items-center justify-center rounded-input text-danger hover:bg-surface transition-colors">
                                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M18 6 6 18"/>
                                                    <path d="m6 6 12 12"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="flex flex-col sm:flex-row sm:items-center gap-2 pt-2 border-t border-beige-200">
                                        <div class="inline-flex items-center self-start border border-ink-secondary/60 rounded-input bg-surface">
                                            <button type="button"
                                                    @click="decreaseQty(index)"
                                                    :aria-label="'Kurangi jumlah ' + item.name"
                                                    class="w-11 h-11 inline-flex items-center justify-center text-sm font-semibold text-coffee-950 hover:bg-beige-200 rounded-l-input transition-colors">
                                                -
                                            </button>
                                            <span class="min-w-8 text-center text-xs font-semibold text-ink tabular-nums" x-text="item.qty"></span>
                                            <button type="button"
                                                    @click="increaseQty(index)"
                                                    :aria-label="'Tambah jumlah ' + item.name"
                                                    class="w-11 h-11 inline-flex items-center justify-center text-sm font-semibold text-coffee-950 hover:bg-beige-200 rounded-r-input transition-colors">
                                                +
                                            </button>
                                        </div>

                                        <div class="flex-1 min-w-0">
                                            <label :for="'pos-item-note-' + index" class="sr-only" x-text="'Catatan barista untuk ' + item.name"></label>
                                            <input :id="'pos-item-note-' + index"
                                                   type="text"
                                                   x-model="item.note"
                                                   placeholder="Catatan barista (opsional)"
                                                   class="w-full min-h-11 px-3 rounded-input bg-surface text-xs text-ink placeholder:text-ink-secondary border border-ink-secondary/60 focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800/20">
                                        </div>
                                    </div>

                                    <input type="hidden" :name="'items[' + index + '][product_id]'" :value="item.id">
                                    <input type="hidden" :name="'items[' + index + '][qty]'" :value="item.qty">
                                    <input type="hidden" :name="'items[' + index + '][variant]'" :value="item.variant ?? ''">
                                    <input type="hidden" :name="'items[' + index + '][note]'" :value="item.note">
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Ringkasan Tagihan & Tombol Pembayaran -->
                    <div class="pt-4 border-t border-beige-200 flex flex-col gap-3 mt-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-medium text-ink-secondary">Total Tagihan</span>
                            <span class="font-body text-2xl font-bold text-coffee-950 tabular-nums" x-text="formatRupiah(totalCart)"></span>
                        </div>

                        <input type="hidden" name="payment_method" x-model="paymentMethod">
                        <input type="hidden" name="cash_received" x-model="cashReceived">

                        @error('payment_method')
                            <p role="alert" class="text-xs text-danger">{{ $message }}</p>
                        @enderror
                        @error('cash_received')
                            <p role="alert" class="text-xs text-danger">{{ $message }}</p>
                        @enderror

                        <div x-cloak x-show="cart.length > 0" class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <button type="button"
                                    @click="openCashModal()"
                                    :disabled="submitting"
                                    class="min-h-11 px-4 rounded-full bg-beige-200 text-coffee-950 border border-beige-300 font-semibold text-xs hover:bg-beige-300 transition-colors flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="20" height="12" x="2" y="6" rx="2"/>
                                    <circle cx="12" cy="12" r="2"/>
                                    <path d="M6 12h.01M18 12h.01"/>
                                </svg>
                                <span>Bayar Tunai</span>
                            </button>

                            <button type="button"
                                    @click="processQris()"
                                    :disabled="submitting"
                                    class="min-h-11 px-4 rounded-full bg-coffee-800 text-surface font-semibold text-xs hover:bg-coffee-950 transition-colors flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="5" height="5" x="3" y="3" rx="1"/>
                                    <rect width="5" height="5" x="16" y="3" rx="1"/>
                                    <rect width="5" height="5" x="3" y="16" rx="1"/>
                                    <path d="M21 16h-3a2 2 0 0 0-2 2v3"/>
                                    <path d="M21 21v.01"/>
                                    <path d="M12 7v3a2 2 0 0 1-2 2H7"/>
                                    <path d="M3 12h.01"/>
                                    <path d="M12 3h.01"/>
                                    <path d="M12 16v.01"/>
                                    <path d="M16 12h1"/>
                                    <path d="M21 12v.01"/>
                                    <path d="M12 21v-1"/>
                                </svg>
                                <span>Bayar QRIS</span>
                            </button>
                        </div>
                    </div>
                </form>
            </aside>
        </div>

        <!-- Modal Pembayaran Tunai -->
        <div x-cloak
             x-show="cashModal"
             @keydown.escape.window="if (cashModal && !submitting) cashModal = false"
             role="dialog"
             aria-modal="true"
             aria-labelledby="cash-modal-title"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60"
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            <div class="bg-surface rounded-modal max-w-md w-full p-6 shadow-modal border border-beige-200 flex flex-col gap-4"
                 @click.away="if (!submitting) cashModal = false">
                <div class="flex items-center justify-between border-b border-beige-200 pb-3">
                    <div class="flex items-center gap-2 text-coffee-950">
                        <svg class="w-5 h-5 text-coffee-800 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="20" height="12" x="2" y="6" rx="2"/>
                            <circle cx="12" cy="12" r="2"/>
                            <path d="M6 12h.01M18 12h.01"/>
                        </svg>
                        <h3 id="cash-modal-title" class="font-heading text-xl font-semibold">Pembayaran Tunai</h3>
                    </div>
                    <button type="button"
                            @click="if (!submitting) cashModal = false"
                            aria-label="Tutup modal pembayaran tunai"
                            class="w-11 h-11 inline-flex items-center justify-center rounded-input text-ink-secondary hover:text-coffee-950 hover:bg-cream-100 transition-colors">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18"/>
                            <path d="m6 6 12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="bg-cream-100 p-4 rounded-card border border-beige-200 flex items-center justify-between gap-2">
                    <span class="text-xs font-medium text-ink-secondary">Total Tagihan</span>
                    <span class="font-body text-2xl font-bold text-coffee-950 tabular-nums" x-text="formatRupiah(totalCart)"></span>
                </div>

                <div>
                    <label for="pos-cash-received" class="block text-xs font-semibold text-ink mb-1.5">Uang Tunai Diterima (Rp)</label>
                    <input id="pos-cash-received"
                           type="number"
                           min="0"
                           step="500"
                           x-model.number="cashReceived"
                           placeholder="0"
                           class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-lg font-semibold text-coffee-950 tabular-nums border border-ink-secondary/60 focus:border-coffee-800 focus:ring-2 focus:ring-coffee-800/20">
                </div>

                <div>
                    <span class="text-xs text-ink-secondary font-medium block mb-1.5">Pecahan Cepat</span>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                        <button type="button" @click="cashReceived = totalCart" class="min-h-11 px-2.5 rounded-input bg-cream-100 border border-beige-300 text-coffee-950 text-xs font-semibold hover:bg-beige-200 transition-colors">Uang Pas</button>
                        <button type="button" @click="cashReceived = 20000" class="min-h-11 px-2.5 rounded-input bg-cream-100 border border-beige-300 text-coffee-950 text-xs font-semibold tabular-nums hover:bg-beige-200 transition-colors">20.000</button>
                        <button type="button" @click="cashReceived = 50000" class="min-h-11 px-2.5 rounded-input bg-cream-100 border border-beige-300 text-coffee-950 text-xs font-semibold tabular-nums hover:bg-beige-200 transition-colors">50.000</button>
                        <button type="button" @click="cashReceived = 100000" class="min-h-11 px-2.5 rounded-input bg-cream-100 border border-beige-300 text-coffee-950 text-xs font-semibold tabular-nums hover:bg-beige-200 transition-colors">100.000</button>
                    </div>
                </div>

                <div class="p-4 rounded-card border bg-surface flex items-center justify-between gap-2"
                     :class="changeAmount >= 0 ? 'border-success/60' : 'border-danger/60'">
                    <span class="text-xs font-semibold"
                          :class="changeAmount >= 0 ? 'text-success' : 'text-danger'"
                          x-text="changeAmount >= 0 ? 'Kembalian' : 'Uang Kurang'"></span>
                    <span class="font-body text-2xl font-bold tabular-nums"
                          :class="changeAmount >= 0 ? 'text-success' : 'text-danger'"
                          x-text="formatRupiah(Math.abs(changeAmount))"></span>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-beige-200">
                    <button type="button"
                            @click="cashModal = false"
                            :disabled="submitting"
                            class="min-h-11 px-4 rounded-full bg-beige-200 text-coffee-950 text-xs font-semibold hover:bg-beige-300 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                        Batal
                    </button>
                    <button type="button"
                            @click="submitCashPayment()"
                            :disabled="submitting || changeAmount < 0"
                            class="min-h-11 px-5 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                        <span x-text="submitting ? 'Memproses...' : 'Konfirmasi & Selesaikan'"></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal Konfirmasi Pembayaran QRIS -->
        <div x-cloak
             x-show="qrisModal"
             @keydown.escape.window="if (qrisModal && !submitting) qrisModal = false"
             role="dialog"
             aria-modal="true"
             aria-labelledby="qris-modal-title"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60"
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            <div class="bg-surface rounded-modal max-w-md w-full p-6 shadow-modal border border-beige-200 flex flex-col gap-4"
                 @click.away="if (!submitting) qrisModal = false">
                <div class="flex items-center justify-between border-b border-beige-200 pb-3">
                    <div class="flex items-center gap-2 text-coffee-950">
                        <svg class="w-5 h-5 text-coffee-800 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="5" height="5" x="3" y="3" rx="1"/>
                            <rect width="5" height="5" x="16" y="3" rx="1"/>
                            <rect width="5" height="5" x="3" y="16" rx="1"/>
                            <path d="M21 16h-3a2 2 0 0 0-2 2v3"/>
                            <path d="M21 21v.01"/>
                            <path d="M12 7v3a2 2 0 0 1-2 2H7"/>
                            <path d="M3 12h.01"/>
                            <path d="M12 3h.01"/>
                            <path d="M12 16v.01"/>
                            <path d="M16 12h1"/>
                            <path d="M21 12v.01"/>
                            <path d="M12 21v-1"/>
                        </svg>
                        <h3 id="qris-modal-title" class="font-heading text-xl font-semibold">Konfirmasi Pembayaran QRIS</h3>
                    </div>
                    <button type="button"
                            @click="if (!submitting) qrisModal = false"
                            aria-label="Tutup modal konfirmasi QRIS"
                            class="w-11 h-11 inline-flex items-center justify-center rounded-input text-ink-secondary hover:text-coffee-950 hover:bg-cream-100 transition-colors">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18"/>
                            <path d="m6 6 12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="bg-cream-100 p-4 rounded-card border border-beige-200 flex items-center justify-between gap-2">
                    <span class="text-xs font-medium text-ink-secondary">Total Tagihan QRIS</span>
                    <span class="font-body text-2xl font-bold text-coffee-950 tabular-nums" x-text="formatRupiah(totalCart)"></span>
                </div>

                <p class="text-xs text-ink-secondary leading-relaxed">
                    Pastikan pembayaran via QRIS dari pelanggan sudah berhasil masuk sebelum menyelesaikan pesanan.
                </p>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-beige-200">
                    <button type="button"
                            @click="qrisModal = false"
                            :disabled="submitting"
                            class="min-h-11 px-4 rounded-full bg-beige-200 text-coffee-950 text-xs font-semibold hover:bg-beige-300 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                        Batal
                    </button>
                    <button type="button"
                            @click="submitQrisPayment()"
                            :disabled="submitting"
                            class="min-h-11 px-5 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                        <span x-text="submitting ? 'Memproses...' : 'Konfirmasi Pembayaran QRIS'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function posApp() {
            return {
                activeCategory: 'all',
                searchQuery: '',
                customerName: {{ \Illuminate\Support\Js::from(old('customer_name', 'Pelanggan Walk-in')) }},
                orderType: {{ \Illuminate\Support\Js::from(old('order_type', old('table_no') ? 'dine_in' : 'takeaway')) }},
                tableNo: {{ \Illuminate\Support\Js::from(old('table_no', '')) }},
                cart: {{ \Illuminate\Support\Js::from($initialCart) }},
                productsIndex: {{ \Illuminate\Support\Js::from($posCatalogProducts) }},
                cashModal: false,
                qrisModal: false,
                submitting: false,
                paymentMethod: {{ \Illuminate\Support\Js::from(old('payment_method', 'cash')) }},
                cashReceived: {{ \Illuminate\Support\Js::from((int) old('cash_received', 0)) }},

                get hasVisibleProducts() {
                    const query = this.searchQuery.trim().toLowerCase();
                    return this.productsIndex.some((product) => {
                        const matchesCategory = this.activeCategory === 'all' || String(product.category_id) === String(this.activeCategory);
                        const matchesQuery = query === '' || product.name_lower.includes(query);
                        return matchesCategory && matchesQuery;
                    });
                },

                get totalItems() {
                    return this.cart.reduce((sum, item) => sum + item.qty, 0);
                },

                get totalCart() {
                    return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
                },

                get total() {
                    return this.totalCart;
                },

                get changeAmount() {
                    return (this.cashReceived || 0) - this.totalCart;
                },

                resetFilters() {
                    this.activeCategory = 'all';
                    this.searchQuery = '';
                },

                addItem(id, name, price, variant) {
                    const existingIndex = this.cart.findIndex(i => i.id === id && i.variant === variant);
                    if (existingIndex > -1) {
                        this.cart[existingIndex].qty += 1;
                    } else {
                        this.cart.push({
                            id: id,
                            name: name,
                            price: price,
                            variant: variant,
                            qty: 1,
                            note: ''
                        });
                    }
                },

                updateQty(index, qty) {
                    if (!this.cart[index]) return;
                    if (qty <= 0) {
                        this.removeItem(index);
                    } else {
                        this.cart[index].qty = qty;
                    }
                },

                increaseQty(index) {
                    if (!this.cart[index]) return;
                    this.cart[index].qty += 1;
                },

                decreaseQty(index) {
                    if (!this.cart[index]) return;
                    if (this.cart[index].qty > 1) {
                        this.cart[index].qty -= 1;
                    } else {
                        this.removeItem(index);
                    }
                },

                removeItem(index) {
                    this.cart.splice(index, 1);
                },

                clearCart() {
                    this.cart = [];
                },

                formatRupiah(val) {
                    return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
                },

                openCashModal() {
                    if (this.cart.length === 0 || this.submitting) return;
                    this.paymentMethod = 'cash';
                    this.cashReceived = this.totalCart;
                    this.cashModal = true;
                },

                submitCashPayment() {
                    if (this.changeAmount < 0 || this.submitting) return;
                    this.paymentMethod = 'cash';
                    this.submitting = true;
                    document.getElementById('posCheckoutForm').submit();
                },

                processQris() {
                    if (this.cart.length === 0 || this.submitting) return;
                    this.paymentMethod = 'qris';
                    this.cashReceived = null;
                    this.qrisModal = true;
                },

                submitQrisPayment() {
                    if (this.cart.length === 0 || this.submitting) return;
                    this.paymentMethod = 'qris';
                    this.cashReceived = null;
                    this.submitting = true;
                    document.getElementById('posCheckoutForm').submit();
                }
            };
        }
    </script>
    @endpush
</x-kasir-layout>
