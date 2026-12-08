<x-customer-layout>
    <x-slot:title>JelangPulang - Satu gelas sebelum arah pulang</x-slot:title>

    {{-- Section 1: Hero full-bleed tanpa blur dengan komposisi kiri untuk teks dan foto cangkir kopi di sisi kanan --}}
    <section class="relative w-full min-h-dvh pt-28 pb-10 lg:pt-32 lg:pb-12 flex flex-col justify-between overflow-hidden bg-cream-100 border-b border-beige-200">
        <img src="{{ asset('images/hero-bg.webp') }}"
             alt=""
             aria-hidden="true"
             width="1024"
             height="682"
             fetchpriority="high"
             class="absolute inset-0 w-full h-full object-cover object-bottom -scale-x-100 opacity-95 pointer-events-none select-none">
        <div class="absolute inset-0 bg-gradient-to-r from-cream-100/95 via-cream-100/80 md:via-cream-100/55 to-cream-100/15 pointer-events-none" aria-hidden="true"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-cream-100/75 via-transparent to-transparent md:hidden pointer-events-none" aria-hidden="true"></div>

        <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 my-auto py-8 lg:py-12">
            <div class="max-w-xl text-left flex flex-col items-start space-y-6">
                <h1 class="font-heading text-4xl sm:text-5xl lg:text-[54px] font-bold text-coffee-950 tracking-tight leading-[1.1]">
                    @if(strcasecmp(trim($storeTagline), 'Satu gelas sebelum arah pulang') === 0)
                        Satu Gelas Sebelum<br>Arah Pulang
                    @else
                        {{ $storeTagline }}
                    @endif
                </h1>

                <p class="text-base sm:text-lg text-coffee-950/90 max-w-lg leading-relaxed">
                    Singgahi soremu dengan racikan biji kopi Nusantara terpilih, semerbak aroma sangrai yang menenangkan, dan jeda sejenak sebelum kembali ke rumah.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="{{ route('catalog.index') }}"
                       class="inline-flex items-center justify-center min-h-11 px-8 py-3.5 rounded-full bg-coffee-800 text-surface text-sm font-semibold hover:bg-coffee-950 active:bg-coffee-950 transition-colors motion-reduce:transition-none shadow-card">
                        Pesan Sekarang
                    </a>
                    <a href="#menu-unggulan"
                       class="inline-flex items-center justify-center min-h-11 px-7 py-3.5 rounded-full bg-surface/95 border border-beige-300 text-coffee-950 text-sm font-semibold hover:bg-beige-200 active:bg-beige-300 transition-colors motion-reduce:transition-none">
                        Lihat Menu Unggulan
                    </a>
                </div>
            </div>
        </div>

        <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5 pt-6 border-t border-coffee-950/15">
                <div class="flex flex-wrap items-start gap-x-8 gap-y-4">
                    <div>
                        <p class="text-xs font-medium text-coffee-950/75">Jam Seduh Sore</p>
                        <p class="font-heading text-xl sm:text-2xl font-bold text-coffee-950 mt-0.5 tabular-nums">{{ str_replace(' WIB', '', $storeHours) }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-coffee-950/75">Biji Kopi</p>
                        <p class="font-heading text-xl sm:text-2xl font-bold text-coffee-950 mt-0.5">Nusantara</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-coffee-950/75">Self-Order</p>
                        <p class="font-heading text-xl sm:text-2xl font-bold text-coffee-950 mt-0.5">QRIS &amp; Tunai</p>
                    </div>
                </div>

                <a href="{{ route('catalog.index') }}"
                   class="self-start lg:self-auto inline-flex items-center gap-2.5 min-h-11 px-4 py-2 rounded-full bg-surface/95 border border-beige-300 shadow-card hover:border-coffee-700 transition-colors motion-reduce:transition-none">
                    <svg class="w-4 h-4 text-coffee-800 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M10 2v2" />
                        <path d="M14 2v2" />
                        <path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1" />
                        <path d="M6 2v2" />
                    </svg>
                    <span class="text-xs sm:text-sm font-medium text-coffee-950 whitespace-nowrap tabular-nums">
                        {{ $categories->count() }} kategori &middot; {{ $featuredProducts->count() }} sajian unggulan hari ini
                    </span>
                </a>
            </div>
        </div>
    </section>

    {{-- Section 2: Sajian Unggulan (6 menu, tampil 3 di desktop + panah kiri/kanan) --}}
    <section id="menu-unggulan"
             x-data="featuredCarousel({{ $featuredProducts->count() }})"
             @resize.window="syncPerPage()"
             class="min-h-dvh flex items-center py-20 lg:py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="w-full">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
                <div>
                    <h2 class="font-heading text-3xl sm:text-4xl font-semibold text-coffee-950 tracking-tight">
                        Sajian Unggulan Hari Ini
                    </h2>
                    <p class="text-sm sm:text-base text-ink-secondary mt-1.5">
                        Racikan favorit yang paling sering dipilih saat jam pulang kerja.
                    </p>
                </div>
                <a href="{{ route('catalog.index') }}"
                   class="min-h-11 inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full border border-beige-300 bg-surface text-sm font-semibold text-coffee-800 hover:bg-beige-200 transition-colors motion-reduce:transition-none self-start md:self-auto">
                    <span>Lihat Semua Katalog</span>
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                </a>
            </div>

            @if($featuredProducts->isEmpty())
                <div class="text-center py-14 px-6 bg-surface rounded-card border border-beige-200 shadow-card">
                    <h3 class="font-heading text-lg font-semibold text-coffee-950">Belum ada menu unggulan hari ini</h3>
                    <p class="text-sm text-ink-secondary mt-1">Jelajahi seluruh pilihan kopi, non-kopi, dan camilan di katalog kami.</p>
                    <a href="{{ route('catalog.index') }}"
                       class="inline-flex items-center justify-center min-h-11 mt-4 px-6 py-2.5 rounded-full bg-coffee-800 text-surface text-sm font-semibold hover:bg-coffee-950 transition-colors motion-reduce:transition-none">
                        Buka Katalog Menu
                    </a>
                </div>
            @else
                <div class="flex items-center gap-3 lg:gap-4">
                    <button type="button"
                            @click="prev()"
                            x-show="pageCount > 1"
                            aria-label="Menu unggulan sebelumnya"
                            class="hidden md:inline-flex items-center justify-center w-11 h-11 rounded-full bg-surface border border-beige-300 text-coffee-950 hover:bg-coffee-800 hover:text-surface hover:border-coffee-800 shadow-card transition-colors motion-reduce:transition-none shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                    </button>

                    <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 lg:gap-6">
                        @foreach($featuredProducts as $product)
                            <article @if($loop->index >= 3) x-cloak @endif
                                     x-show="isVisible({{ $loop->index }})"
                                     class="bg-surface rounded-card p-4 shadow-card border border-beige-200 flex flex-col justify-between">
                                <div>
                                    <div class="relative aspect-[4/3] w-full overflow-hidden rounded-xl bg-cream-100 border border-beige-200 mb-3.5">
                                        @if($product->photo)
                                            <img src="{{ asset($product->photo) }}"
                                                 alt="{{ $product->name }}"
                                                 width="800"
                                                 height="600"
                                                 loading="lazy"
                                                 decoding="async"
                                                 class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-coffee-700/60" aria-hidden="true">
                                                <svg class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M10 2v2" />
                                                    <path d="M14 2v2" />
                                                    <path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1" />
                                                    <path d="M6 2v2" />
                                                </svg>
                                            </div>
                                        @endif
                                        <span class="absolute top-2.5 left-2.5 px-2.5 py-1 rounded-full bg-surface border border-beige-200 text-coffee-950 text-[11px] font-medium">
                                            {{ $product->category->name }}
                                        </span>
                                    </div>

                                    <h3 class="font-heading text-lg font-semibold text-coffee-950 leading-snug">{{ $product->name }}</h3>
                                    <p class="text-xs sm:text-sm text-ink-secondary mt-1 leading-relaxed line-clamp-2">
                                        {{ $product->description }}
                                    </p>

                                    @if($product->has_hot || $product->has_ice)
                                        <p class="text-xs font-medium text-coffee-700 mt-2">
                                            @if($product->has_ice && $product->has_hot)
                                                Tersedia: Hot / Ice
                                            @elseif($product->has_ice)
                                                Tersedia: Dingin (Ice)
                                            @else
                                                Tersedia: Hangat (Hot)
                                            @endif
                                        </p>
                                    @endif
                                </div>

                                <div class="mt-4 pt-3.5 border-t border-beige-200 flex items-center justify-between gap-2">
                                    <span class="font-body text-base font-semibold text-coffee-800 tabular-nums">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </span>
                                    <a href="{{ route('catalog.index', ['kategori' => $product->category->slug]) }}"
                                       class="min-h-11 inline-flex items-center justify-center px-5 py-2 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 active:bg-coffee-950 transition-colors motion-reduce:transition-none">
                                        Pesan
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <button type="button"
                            @click="next()"
                            x-show="pageCount > 1"
                            aria-label="Menu unggulan berikutnya"
                            class="hidden md:inline-flex items-center justify-center w-11 h-11 rounded-full bg-surface border border-beige-300 text-coffee-950 hover:bg-coffee-800 hover:text-surface hover:border-coffee-800 shadow-card transition-colors motion-reduce:transition-none shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </button>
                </div>

                <div x-show="pageCount > 1" class="mt-6 flex items-center justify-between md:justify-center gap-4">
                    <button type="button"
                            @click="prev()"
                            aria-label="Menu unggulan sebelumnya"
                            class="md:hidden inline-flex items-center justify-center w-11 h-11 rounded-full bg-surface border border-beige-300 text-coffee-950 hover:bg-coffee-800 hover:text-surface shadow-card transition-colors motion-reduce:transition-none shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                    </button>

                    <div class="flex items-center gap-2">
                        <template x-for="page in pageCount" :key="page">
                            <button type="button"
                                    @click="goTo(page - 1)"
                                    :aria-label="'Halaman menu ' + page"
                                    class="min-h-11 min-w-6 inline-flex items-center justify-center px-1">
                                <span class="block h-2 rounded-full transition-all"
                                      :class="currentPage === (page - 1) ? 'w-6 bg-coffee-800' : 'w-2 bg-beige-300'"></span>
                            </button>
                        </template>
                    </div>

                    <button type="button"
                            @click="next()"
                            aria-label="Menu unggulan berikutnya"
                            class="md:hidden inline-flex items-center justify-center w-11 h-11 rounded-full bg-surface border border-beige-300 text-coffee-950 hover:bg-coffee-800 hover:text-surface shadow-card transition-colors motion-reduce:transition-none shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </button>
                </div>
            @endif
        </div>
    </section>

    {{-- Section 3: Cara Pesan dari Meja --}}
    <section class="min-h-dvh flex items-center py-20 lg:py-24 bg-surface border-y border-beige-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            <div class="lg:col-span-5 space-y-4">
                <h2 class="font-heading text-3xl sm:text-4xl font-semibold text-coffee-950 tracking-tight leading-tight">
                    Cara Pesan dari Meja
                </h2>
                <p class="text-sm sm:text-base text-ink-secondary leading-relaxed">
                    Duduk dulu dengan tenang. Pesanan diracik setelah Anda memilih menu dan mengonfirmasi pembayaran langsung dari ponsel.
                </p>
                <div class="pt-2">
                    <a href="{{ route('catalog.index') }}"
                       class="min-h-11 inline-flex items-center px-6 py-3 rounded-full bg-cream-100 border border-beige-300 text-coffee-950 text-sm font-semibold hover:bg-beige-200 transition-colors motion-reduce:transition-none">
                        Mulai Pilih Menu
                    </a>
                </div>
            </div>

            <ol class="lg:col-span-7 divide-y divide-beige-200 border-y border-beige-200">
                <li class="py-6 sm:py-7 flex items-start gap-5 sm:gap-6">
                    <span class="font-heading text-2xl font-bold text-coffee-700 tabular-nums shrink-0 pt-0.5">01</span>
                    <div>
                        <h3 class="font-heading text-xl font-semibold text-coffee-950">Pilih Menu &amp; Nomor Meja</h3>
                        <p class="text-sm sm:text-base text-ink-secondary mt-1.5 leading-relaxed">
                            Buka katalog, atur pilihan suhu, tingkat manis, kepadatan es, atau add-on untuk minuman, lalu isi nomor meja Anda saat checkout.
                        </p>
                    </div>
                </li>
                <li class="py-6 sm:py-7 flex items-start gap-5 sm:gap-6">
                    <span class="font-heading text-2xl font-bold text-coffee-700 tabular-nums shrink-0 pt-0.5">02</span>
                    <div>
                        <h3 class="font-heading text-xl font-semibold text-coffee-950">Bayar via QRIS atau Kasir</h3>
                        <p class="text-sm sm:text-base text-ink-secondary mt-1.5 leading-relaxed">
                            Selesaikan pembayaran lewat QRIS dengan unggah bukti transfer, atau pilih bayar langsung di meja kasir tanpa perlu antre lama.
                        </p>
                    </div>
                </li>
                <li class="py-6 sm:py-7 flex items-start gap-5 sm:gap-6">
                    <span class="font-heading text-2xl font-bold text-coffee-700 tabular-nums shrink-0 pt-0.5">03</span>
                    <div>
                        <h3 class="font-heading text-xl font-semibold text-coffee-950">Pantau Status Hingga Siap</h3>
                        <p class="text-sm sm:text-base text-ink-secondary mt-1.5 leading-relaxed">
                            Status pesanan diperbarui otomatis dari verifikasi kasir, proses peracikan barista, hingga minuman siap diantar atau diambil.
                        </p>
                    </div>
                </li>
            </ol>
        </div>
    </section>

    {{-- Section 4: Ruang & Fasilitas Kedai --}}
    <section class="min-h-dvh flex items-center py-20 lg:py-24 bg-cream-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            <div class="lg:col-span-4 space-y-3">
                <h2 class="font-heading text-3xl sm:text-4xl font-semibold text-coffee-950 tracking-tight leading-tight">
                    Ruang &amp; Fasilitas Kedai
                </h2>
                <p class="text-sm sm:text-base text-ink-secondary leading-relaxed">
                    Disiapkan untuk singgah sebentar atau menyelesaikan pekerjaan sebelum pulang.
                </p>
            </div>

            <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="flex items-start gap-4 p-5 sm:p-6 rounded-card bg-surface border border-beige-200 shadow-card">
                    <div class="w-10 h-10 rounded-input bg-cream-100 text-coffee-800 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2" />
                            <circle cx="7" cy="17" r="2" />
                            <path d="M9 17h6" />
                            <circle cx="17" cy="17" r="2" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-heading text-base font-semibold text-coffee-950">Area Parkir</h3>
                        <p class="text-sm text-ink-secondary mt-1">Tersedia tempat parkir motor dan mobil.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4 p-5 sm:p-6 rounded-card bg-surface border border-beige-200 shadow-card">
                    <div class="w-10 h-10 rounded-input bg-cream-100 text-coffee-800 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 20h.01" />
                            <path d="M2 8.82a15 15 0 0 1 20 0" />
                            <path d="M5 12.859a10 10 0 0 1 14 0" />
                            <path d="M8.5 16.429a5 5 0 0 1 7 0" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-heading text-base font-semibold text-coffee-950">Koneksi Wi-Fi</h3>
                        <p class="text-sm text-ink-secondary mt-1">Jaringan Wi-Fi kedai untuk kerja dan belajar.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4 p-5 sm:p-6 rounded-card bg-surface border border-beige-200 shadow-card">
                    <div class="w-10 h-10 rounded-input bg-cream-100 text-coffee-800 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 22v-5" />
                            <path d="M9 8V2" />
                            <path d="M15 8V2" />
                            <path d="M18 8v5a4 4 0 0 1-4 4h-4a4 4 0 0 1-4-4V8Z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-heading text-base font-semibold text-coffee-950">Stopkontak di Meja</h3>
                        <p class="text-sm text-ink-secondary mt-1">Colokan listrik tersedia di area duduk.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4 p-5 sm:p-6 rounded-card bg-surface border border-beige-200 shadow-card">
                    <div class="w-10 h-10 rounded-input bg-cream-100 text-coffee-800 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-heading text-base font-semibold text-coffee-950">Musholla</h3>
                        <p class="text-sm text-ink-secondary mt-1">Ruang ibadah yang bersih dan nyaman.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4 p-5 sm:p-6 rounded-card bg-surface border border-beige-200 shadow-card">
                    <div class="w-10 h-10 rounded-input bg-cream-100 text-coffee-800 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14 4v10.54a4 4 0 1 1-4 0V4a2 2 0 0 1 4 0Z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-heading text-base font-semibold text-coffee-950">Indoor Bebas Asap</h3>
                        <p class="text-sm text-ink-secondary mt-1">Area ber-AC yang sejuk untuk bekerja.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4 p-5 sm:p-6 rounded-card bg-surface border border-beige-200 shadow-card">
                    <div class="w-10 h-10 rounded-input bg-cream-100 text-coffee-800 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-heading text-base font-semibold text-coffee-950">Teras Semi-Outdoor</h3>
                        <p class="text-sm text-ink-secondary mt-1">Area terbuka untuk menikmati suasana sore.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 5: Pertanyaan Umum (6 FAQ sesuai flow aplikasi) --}}
    <section class="min-h-dvh flex items-center py-20 lg:py-24 bg-surface border-t border-beige-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
            <div class="lg:col-span-4 space-y-3">
                <h2 class="font-heading text-3xl sm:text-4xl font-semibold text-coffee-950 tracking-tight leading-tight">
                    Pertanyaan Umum
                </h2>
                <p class="text-sm sm:text-base text-ink-secondary leading-relaxed">
                    Informasi lengkap seputar pemesanan mandiri, pembayaran, dan fasilitas sebelum Anda singgah.
                </p>
            </div>

            <div class="lg:col-span-8 space-y-3">
                <details class="group bg-cream-100 rounded-card border border-beige-200">
                    <summary class="min-h-11 flex items-center justify-between gap-4 p-4 sm:p-5 list-none cursor-pointer font-heading font-semibold text-base text-coffee-950 rounded-card">
                        <span>Bagaimana cara memesan mandiri dari meja tanpa antre?</span>
                        <svg class="w-5 h-5 text-coffee-800 shrink-0 group-open:rotate-180 transition-transform motion-reduce:transition-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </summary>
                    <p class="px-4 sm:px-5 pb-4 sm:pb-5 text-sm text-ink-secondary leading-relaxed">
                        Buka halaman Katalog Menu, pilih minuman (bisa atur Hot/Ice, tingkat manis, kepadatan es, dan add-on) atau tambah camilan langsung dalam 1 klik. Lanjut ke Checkout lalu pilih Dine-in dan isi nomor meja Anda atau pilih Takeaway.
                    </p>
                </details>

                <details class="group bg-cream-100 rounded-card border border-beige-200">
                    <summary class="min-h-11 flex items-center justify-between gap-4 p-4 sm:p-5 list-none cursor-pointer font-heading font-semibold text-base text-coffee-950 rounded-card">
                        <span>Apakah wajib mendaftar atau login akun untuk memesan?</span>
                        <svg class="w-5 h-5 text-coffee-800 shrink-0 group-open:rotate-180 transition-transform motion-reduce:transition-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </summary>
                    <p class="px-4 sm:px-5 pb-4 sm:pb-5 text-sm text-ink-secondary leading-relaxed">
                        Tidak wajib. Tamu tetap bisa pesan cepat tanpa login cukup dengan mengisi nama pemesan dan memantau progres lewat tautan nomor pesanan. Jika login sebagai pelanggan, Anda mendapat Beranda Akun khusus serta riwayat transaksi tersimpan.
                    </p>
                </details>

                <details class="group bg-cream-100 rounded-card border border-beige-200">
                    <summary class="min-h-11 flex items-center justify-between gap-4 p-4 sm:p-5 list-none cursor-pointer font-heading font-semibold text-base text-coffee-950 rounded-card">
                        <span>Metode pembayaran apa saja yang tersedia saat ini?</span>
                        <svg class="w-5 h-5 text-coffee-800 shrink-0 group-open:rotate-180 transition-transform motion-reduce:transition-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </summary>
                    <p class="px-4 sm:px-5 pb-4 sm:pb-5 text-sm text-ink-secondary leading-relaxed">
                        Tersedia QRIS (pindai QR toko lalu unggah bukti bayar JPG/PNG maks. 2 MB) dan Bayar di Kasir (Tunai) dengan menyebutkan nomor pesanan ke meja kasir. Barista mulai meracik segera setelah pembayaran diverifikasi kasir.
                    </p>
                </details>

                <details class="group bg-cream-100 rounded-card border border-beige-200">
                    <summary class="min-h-11 flex items-center justify-between gap-4 p-4 sm:p-5 list-none cursor-pointer font-heading font-semibold text-base text-coffee-950 rounded-card">
                        <span>Bagaimana jika saya belum unggah bukti QRIS atau pembayaran ditolak?</span>
                        <svg class="w-5 h-5 text-coffee-800 shrink-0 group-open:rotate-180 transition-transform motion-reduce:transition-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </summary>
                    <p class="px-4 sm:px-5 pb-4 sm:pb-5 text-sm text-ink-secondary leading-relaxed">
                        Anda memiliki batas waktu 30 menit setelah checkout. Selama belum kedaluwarsa, buka kembali halaman pembayaran dari tombol Pantau di Beranda Akun (bila login) atau dari halaman status pesanan untuk mengunggah ulang bukti bayar.
                    </p>
                </details>

                <details class="group bg-cream-100 rounded-card border border-beige-200">
                    <summary class="min-h-11 flex items-center justify-between gap-4 p-4 sm:p-5 list-none cursor-pointer font-heading font-semibold text-base text-coffee-950 rounded-card">
                        <span>Apakah tersedia Wi-Fi, stopkontak, dan reservasi meja kerja?</span>
                        <svg class="w-5 h-5 text-coffee-800 shrink-0 group-open:rotate-180 transition-transform motion-reduce:transition-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </summary>
                    <p class="px-4 sm:px-5 pb-4 sm:pb-5 text-sm text-ink-secondary leading-relaxed">
                        Ya, tersedia Wi-Fi kedai, stopkontak di area duduk, ruang indoor ber-AC bebas asap, dan teras semi-outdoor. Untuk reservasi meja kelompok, silakan hubungi WhatsApp kedai melalui halaman Kontak sebelum berkunjung.
                    </p>
                </details>

                <details class="group bg-cream-100 rounded-card border border-beige-200">
                    <summary class="min-h-11 flex items-center justify-between gap-4 p-4 sm:p-5 list-none cursor-pointer font-heading font-semibold text-base text-coffee-950 rounded-card">
                        <span>Kapan jam operasional kedai dan bisakah memesan untuk acara kantor?</span>
                        <svg class="w-5 h-5 text-coffee-800 shrink-0 group-open:rotate-180 transition-transform motion-reduce:transition-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </summary>
                    <p class="px-4 sm:px-5 pb-4 sm:pb-5 text-sm text-ink-secondary leading-relaxed">
                        JelangPulang melayani setiap hari Senin - Minggu pada pukul {{ $storeHours }}. Untuk pemesanan jumlah banyak atau acara kantor, silakan koordinasi minimal sehari sebelumnya lewat halaman Kontak.
                    </p>
                </details>
            </div>
        </div>
    </section>

    {{-- Section 6: CTA Penutup (terpisah dari footer) --}}
    <section class="w-full min-h-dvh flex items-center py-20 lg:py-24 bg-coffee-950 text-surface">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center flex flex-col items-center space-y-6">
            <h2 class="font-heading text-3xl sm:text-5xl font-semibold text-surface leading-tight tracking-tight">
                Pintu selalu terbuka sebelum arah pulangmu.
            </h2>
            <p class="text-sm sm:text-lg text-cream-100 leading-relaxed max-w-2xl">
                Singgahlah sejenak di {{ $storeAddress }}. Biarkan bising kota surut pelan ditemani seduhan kopi hangat.
            </p>
            <div class="flex flex-wrap justify-center items-center gap-3 pt-2">
                <a href="{{ route('catalog.index') }}"
                   class="min-h-11 inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-beige-200 text-coffee-950 text-sm font-semibold hover:bg-cream-100 transition-colors motion-reduce:transition-none">
                    Pesan Sekarang
                </a>
                <a href="{{ route('about') }}"
                   class="min-h-11 inline-flex items-center justify-center px-7 py-3.5 rounded-full border border-beige-300 text-surface text-sm font-semibold hover:bg-coffee-800 transition-colors motion-reduce:transition-none">
                    Kisah di Balik Kedai
                </a>
            </div>
        </div>
    </section>

    @push('scripts')
    <script>
        function featuredCarousel(totalItems) {
            return {
                total: Number(totalItems) || 0,
                perPage: 3,
                currentPage: 0,

                init() {
                    this.syncPerPage();
                },

                get pageCount() {
                    return Math.max(1, Math.ceil(this.total / this.perPage));
                },

                syncPerPage() {
                    const width = window.innerWidth;
                    this.perPage = width >= 1024 ? 3 : (width >= 640 ? 2 : 1);
                    if (this.currentPage >= this.pageCount) {
                        this.currentPage = Math.max(0, this.pageCount - 1);
                    }
                },

                isVisible(index) {
                    const start = this.currentPage * this.perPage;
                    const end = start + this.perPage;
                    return index >= start && index < end;
                },

                prev() {
                    this.currentPage = (this.currentPage - 1 + this.pageCount) % this.pageCount;
                },

                next() {
                    this.currentPage = (this.currentPage + 1) % this.pageCount;
                },

                goTo(page) {
                    this.currentPage = Math.max(0, Math.min(page, this.pageCount - 1));
                },
            };
        }
    </script>
    @endpush
</x-customer-layout>
