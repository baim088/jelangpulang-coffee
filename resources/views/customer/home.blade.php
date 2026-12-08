<x-customer-layout>
    <x-slot:title>JelangPulang - Satu gelas sebelum arah pulang</x-slot:title>

    <section class="w-full bg-cream-100 pt-8 pb-14 lg:py-12 lg:min-h-[calc(100dvh-5rem)] lg:flex lg:items-center border-b border-beige-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-7 space-y-6">

                    <h1 class="font-heading text-4xl sm:text-5xl lg:text-6xl font-bold text-coffee-950 tracking-tight leading-[1.1]">
                        {{ $storeTagline }}.
                    </h1>

                    <p class="text-base sm:text-lg text-ink-secondary max-w-xl leading-relaxed">
                        Singgahi soremu dengan racikan biji kopi Nusantara terpilih, semerbak aroma sangrai yang menenangkan, dan jeda sejenak sebelum kembali ke rumah.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a href="{{ route('catalog.index') }}"
                           class="inline-flex items-center justify-center min-h-11 px-7 py-3 rounded-full bg-coffee-800 text-surface text-sm font-semibold hover:bg-coffee-950 active:bg-coffee-950 transition-colors motion-reduce:transition-none">
                            Pesan Sekarang
                        </a>
                        <a href="#menu-unggulan"
                           class="inline-flex items-center justify-center min-h-11 px-6 py-3 rounded-full bg-surface border border-beige-300 text-coffee-950 text-sm font-semibold hover:bg-beige-200 active:bg-beige-300 transition-colors motion-reduce:transition-none">
                            Lihat Menu Unggulan
                        </a>
                    </div>

                    <div class="pt-6 grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6 max-w-xl border-t border-beige-200">
                        <div>
                            <p class="font-heading text-base font-semibold text-coffee-950">Biji Kopi Nusantara</p>
                            <p class="text-xs text-ink-secondary mt-0.5">Racikan house blend harian</p>
                        </div>
                        <div>
                            <p class="font-heading text-base font-semibold text-coffee-950">Self-Order QRIS</p>
                            <p class="text-xs text-ink-secondary mt-0.5">Pesan langsung dari meja</p>
                        </div>
                        <div>
                            <p class="font-heading text-base font-semibold text-coffee-950">Racik Langsung</p>
                            <p class="text-xs text-ink-secondary mt-0.5">Pilihan hangat atau dingin</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 flex justify-center lg:justify-end">
                    <div class="w-full max-w-sm rounded-modal overflow-hidden bg-surface border border-beige-200 shadow-card">
                        <div class="aspect-square w-full bg-cream-100 overflow-hidden">
                            <img src="{{ asset('images/menu/kopi-jelang-pulang.webp') }}"
                                 alt="Kopi Jelang Pulang, espresso dengan susu segar, gula aren, dan sea salt cream"
                                 width="800"
                                 height="800"
                                 fetchpriority="high"
                                 class="w-full h-full object-cover">
                        </div>
                        <div class="p-5 bg-coffee-950 text-surface space-y-1">
                            <span class="text-xs font-medium text-beige-300 block">Signature Kedai</span>
                            <p class="font-heading text-xl font-semibold text-surface">Kopi Jelang Pulang</p>
                            <p class="text-xs text-cream-100 leading-relaxed">
                                Espresso, susu segar, gula aren, dan sea salt cream.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="menu-unggulan" class="py-14 lg:py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
            <div>
                <h2 class="font-heading text-2xl sm:text-3xl font-semibold text-coffee-950 tracking-tight">
                    Sajian Unggulan Hari Ini
                </h2>
                <p class="text-sm text-ink-secondary mt-1">
                    Racikan favorit yang paling sering dipilih saat jam pulang kerja.
                </p>
            </div>
            <a href="{{ route('catalog.index') }}"
               class="min-h-11 inline-flex items-center gap-1.5 px-4 rounded-full border border-beige-300 bg-surface text-sm font-semibold text-coffee-800 hover:bg-beige-200 transition-colors motion-reduce:transition-none self-start md:self-auto">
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
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($featuredProducts as $product)
                    <article class="bg-surface rounded-card p-4 shadow-card border border-beige-200 flex flex-col justify-between">
                        <div>
                            <div class="relative aspect-square w-full overflow-hidden rounded-xl bg-cream-100 border border-beige-200 mb-3.5">
                                @if($product->photo)
                                    <img src="{{ asset($product->photo) }}"
                                         alt="{{ $product->name }}"
                                         width="800"
                                         height="800"
                                         loading="lazy"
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
                            <p class="text-xs text-ink-secondary mt-1 leading-relaxed line-clamp-2">
                                {{ $product->description }}
                            </p>

                            @if($product->has_hot || $product->has_ice)
                                <p class="text-[11px] font-medium text-coffee-700 mt-2">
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
        @endif
    </section>

    <section class="py-14 bg-surface border-y border-beige-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            <div class="lg:col-span-4 space-y-3">
                <h2 class="font-heading text-2xl sm:text-3xl font-semibold text-coffee-950 tracking-tight">
                    Cara Pesan dari Meja
                </h2>
                <p class="text-sm text-ink-secondary leading-relaxed">
                    Duduk dulu dengan tenang. Pesanan diracik setelah Anda memilih menu dan mengonfirmasi pembayaran langsung dari ponsel.
                </p>
                <div class="pt-1">
                    <a href="{{ route('catalog.index') }}"
                       class="min-h-11 inline-flex items-center px-5 py-2.5 rounded-full bg-cream-100 border border-beige-300 text-coffee-950 text-sm font-semibold hover:bg-beige-200 transition-colors motion-reduce:transition-none">
                        Mulai Pilih Menu
                    </a>
                </div>
            </div>

            <ol class="lg:col-span-8 divide-y divide-beige-200 border-y border-beige-200">
                <li class="py-5 flex items-start gap-4 sm:gap-6">
                    <span class="font-heading text-xl font-bold text-coffee-700 tabular-nums shrink-0 pt-0.5">01</span>
                    <div>
                        <h3 class="font-heading text-lg font-semibold text-coffee-950">Pilih Menu &amp; Nomor Meja</h3>
                        <p class="text-sm text-ink-secondary mt-1 leading-relaxed">
                            Buka katalog, atur pilihan suhu, tingkat manis, kepadatan es, atau add-on sesuai selera, lalu isi nomor meja Anda.
                        </p>
                    </div>
                </li>
                <li class="py-5 flex items-start gap-4 sm:gap-6">
                    <span class="font-heading text-xl font-bold text-coffee-700 tabular-nums shrink-0 pt-0.5">02</span>
                    <div>
                        <h3 class="font-heading text-lg font-semibold text-coffee-950">Bayar via QRIS atau Kasir</h3>
                        <p class="text-sm text-ink-secondary mt-1 leading-relaxed">
                            Selesaikan pembayaran lewat QRIS dengan unggah bukti transfer, atau pilih bayar langsung di meja kasir.
                        </p>
                    </div>
                </li>
                <li class="py-5 flex items-start gap-4 sm:gap-6">
                    <span class="font-heading text-xl font-bold text-coffee-700 tabular-nums shrink-0 pt-0.5">03</span>
                    <div>
                        <h3 class="font-heading text-lg font-semibold text-coffee-950">Pantau Status Hingga Siap</h3>
                        <p class="text-sm text-ink-secondary mt-1 leading-relaxed">
                            Status pesanan diperbarui otomatis dari verifikasi kasir hingga minuman siap diantar atau diambil.
                        </p>
                    </div>
                </li>
            </ol>
        </div>
    </section>

    <section class="py-14 bg-cream-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            <div class="lg:col-span-4 space-y-2">
                <h2 class="font-heading text-2xl sm:text-3xl font-semibold text-coffee-950 tracking-tight">
                    Ruang &amp; Fasilitas Kedai
                </h2>
                <p class="text-sm text-ink-secondary leading-relaxed">
                    Disiapkan untuk singgah sebentar atau menyelesaikan pekerjaan sebelum pulang.
                </p>
            </div>

            <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="flex items-start gap-3 p-4 rounded-card bg-surface border border-beige-200">
                    <svg class="w-5 h-5 text-coffee-800 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2" />
                        <circle cx="7" cy="17" r="2" />
                        <path d="M9 17h6" />
                        <circle cx="17" cy="17" r="2" />
                    </svg>
                    <div>
                        <h3 class="font-heading text-sm font-semibold text-coffee-950">Area Parkir</h3>
                        <p class="text-xs text-ink-secondary mt-0.5">Tersedia tempat parkir motor dan mobil.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3 p-4 rounded-card bg-surface border border-beige-200">
                    <svg class="w-5 h-5 text-coffee-800 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 20h.01" />
                        <path d="M2 8.82a15 15 0 0 1 20 0" />
                        <path d="M5 12.859a10 10 0 0 1 14 0" />
                        <path d="M8.5 16.429a5 5 0 0 1 7 0" />
                    </svg>
                    <div>
                        <h3 class="font-heading text-sm font-semibold text-coffee-950">Koneksi Wi-Fi</h3>
                        <p class="text-xs text-ink-secondary mt-0.5">Jaringan Wi-Fi kedai untuk kerja dan belajar.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3 p-4 rounded-card bg-surface border border-beige-200">
                    <svg class="w-5 h-5 text-coffee-800 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 22v-5" />
                        <path d="M9 8V2" />
                        <path d="M15 8V2" />
                        <path d="M18 8v5a4 4 0 0 1-4 4h-4a4 4 0 0 1-4-4V8Z" />
                    </svg>
                    <div>
                        <h3 class="font-heading text-sm font-semibold text-coffee-950">Stopkontak di Meja</h3>
                        <p class="text-xs text-ink-secondary mt-0.5">Colokan listrik tersedia di area duduk.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3 p-4 rounded-card bg-surface border border-beige-200">
                    <svg class="w-5 h-5 text-coffee-800 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
                    </svg>
                    <div>
                        <h3 class="font-heading text-sm font-semibold text-coffee-950">Musholla</h3>
                        <p class="text-xs text-ink-secondary mt-0.5">Ruang ibadah yang bersih dan nyaman.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3 p-4 rounded-card bg-surface border border-beige-200">
                    <svg class="w-5 h-5 text-coffee-800 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14 4v10.54a4 4 0 1 1-4 0V4a2 2 0 0 1 4 0Z" />
                    </svg>
                    <div>
                        <h3 class="font-heading text-sm font-semibold text-coffee-950">Indoor Bebas Asap</h3>
                        <p class="text-xs text-ink-secondary mt-0.5">Area ber-AC yang sejuk untuk bekerja.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3 p-4 rounded-card bg-surface border border-beige-200">
                    <svg class="w-5 h-5 text-coffee-800 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                    </svg>
                    <div>
                        <h3 class="font-heading text-sm font-semibold text-coffee-950">Teras Semi-Outdoor</h3>
                        <p class="text-xs text-ink-secondary mt-0.5">Area terbuka untuk menikmati suasana sore.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-14 bg-surface border-t border-beige-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            <div class="lg:col-span-4 space-y-2">
                <h2 class="font-heading text-2xl sm:text-3xl font-semibold text-coffee-950 tracking-tight">
                    Pertanyaan Umum
                </h2>
                <p class="text-sm text-ink-secondary leading-relaxed">
                    Hal yang paling sering ditanyakan pengunjung sebelum mampir ke JelangPulang.
                </p>
            </div>

            <div class="lg:col-span-8 space-y-3">
                <details class="group bg-cream-100 rounded-card border border-beige-200">
                    <summary class="min-h-11 flex items-center justify-between gap-4 p-4 sm:p-5 list-none font-heading font-semibold text-base text-coffee-950 rounded-card">
                        <span>Apakah bisa reservasi meja untuk kerja kelompok atau diskusi santai?</span>
                        <svg class="w-5 h-5 text-coffee-800 shrink-0 group-open:rotate-180 transition-transform motion-reduce:transition-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </summary>
                    <p class="px-4 sm:px-5 pb-4 sm:pb-5 text-sm text-ink-secondary leading-relaxed">
                        Bisa. Silakan hubungi WhatsApp kedai terlebih dahulu sebelum datang agar meja komunal dapat disiapkan.
                    </p>
                </details>

                <details class="group bg-cream-100 rounded-card border border-beige-200">
                    <summary class="min-h-11 flex items-center justify-between gap-4 p-4 sm:p-5 list-none font-heading font-semibold text-base text-coffee-950 rounded-card">
                        <span>Apakah tersedia colokan listrik dan jaringan Wi-Fi?</span>
                        <svg class="w-5 h-5 text-coffee-800 shrink-0 group-open:rotate-180 transition-transform motion-reduce:transition-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </summary>
                    <p class="px-4 sm:px-5 pb-4 sm:pb-5 text-sm text-ink-secondary leading-relaxed">
                        Ya, area duduk dilengkapi stopkontak dan koneksi Wi-Fi kedai untuk Anda yang ingin menyelesaikan pekerjaan sebelum pulang.
                    </p>
                </details>

                <details class="group bg-cream-100 rounded-card border border-beige-200">
                    <summary class="min-h-11 flex items-center justify-between gap-4 p-4 sm:p-5 list-none font-heading font-semibold text-base text-coffee-950 rounded-card">
                        <span>Bagaimana jika ingin memesan kopi untuk acara kantor atau dalam jumlah banyak?</span>
                        <svg class="w-5 h-5 text-coffee-800 shrink-0 group-open:rotate-180 transition-transform motion-reduce:transition-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </summary>
                    <p class="px-4 sm:px-5 pb-4 sm:pb-5 text-sm text-ink-secondary leading-relaxed">
                        Anda bisa menghubungi kami lewat halaman Kontak atau WhatsApp kedai minimal sehari sebelumnya agar penyiapan bahan dan kemasan terjadwal rapi.
                    </p>
                </details>
            </div>
        </div>
    </section>

    <section class="w-full bg-coffee-950 text-surface py-14 sm:py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center flex flex-col items-center space-y-4">
            <h2 class="font-heading text-3xl sm:text-4xl font-semibold text-surface leading-tight tracking-tight">
                Pintu selalu terbuka sebelum arah pulangmu.
            </h2>
            <p class="text-sm sm:text-base text-cream-100 leading-relaxed max-w-xl">
                Singgahlah sejenak di {{ $storeAddress }}. Biarkan bising kota surut pelan ditemani seduhan kopi hangat.
            </p>
            <div class="flex flex-wrap justify-center items-center gap-3 pt-2">
                <a href="{{ route('catalog.index') }}"
                   class="min-h-11 inline-flex items-center justify-center px-7 py-3 rounded-full bg-beige-200 text-coffee-950 text-sm font-semibold hover:bg-cream-100 transition-colors motion-reduce:transition-none">
                    Pesan Sekarang
                </a>
                <a href="{{ route('about') }}"
                   class="min-h-11 inline-flex items-center justify-center px-7 py-3 rounded-full border border-beige-300 text-surface text-sm font-semibold hover:bg-coffee-800 transition-colors motion-reduce:transition-none">
                    Kisah di Balik Kedai
                </a>
            </div>
        </div>
    </section>
</x-customer-layout>
