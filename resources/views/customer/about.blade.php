<x-customer-layout>
    <x-slot:title>Tentang Kami - JelangPulang Coffee</x-slot:title>

    <section class="w-full bg-cream-100 pt-8 pb-14 lg:pt-14 lg:pb-16 border-b border-beige-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-7 space-y-5">
                    <h1 class="font-heading text-2xl sm:text-4xl lg:text-5xl font-bold text-coffee-950 tracking-tight leading-[1.1]">
                        Ruang transisi dari hiruk-pikuk menuju rumah.
                    </h1>
                    <p class="text-base sm:text-lg text-ink-secondary max-w-2xl leading-relaxed">
                        JelangPulang lahir di antara desing lalu lintas sore dan kebutuhan sederhana untuk bernapas sejenak. Sebelum menembus perjalanan pulang, kami menyiapkan secangkir seduhan hangat sebagai jeda antara beban hari ini dan kenyamanan rumah.
                    </p>
                </div>

                <div class="lg:col-span-5">
                    <div class="rounded-modal overflow-hidden bg-surface border border-beige-200 shadow-card">
                        <div class="aspect-[4/3] w-full bg-cream-100 overflow-hidden">
                            <img src="{{ asset('images/about/sudut-kedai.webp') }}"
                                 alt="Suasana lampu hangat dan papan menu di kedai JelangPulang"
                                 width="800"
                                 height="600"
                                 fetchpriority="high"
                                 class="w-full h-full object-cover">
                        </div>
                        <div class="px-5 py-4 bg-surface border-t border-beige-200">
                            <p class="font-heading text-sm font-semibold text-coffee-950">{{ $storeTagline }}</p>
                            <p class="text-xs text-ink-secondary mt-0.5">{{ $storeAddress }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-10 border-t border-beige-200">
                <div class="max-w-xl mb-10">
                    <h2 class="font-heading text-2xl sm:text-3xl font-semibold text-coffee-950 tracking-tight">
                        Perjalanan JelangPulang
                    </h2>
                    <p class="text-sm text-ink-secondary mt-1">
                        Langkah bertahap yang membentuk ruang singgah sore kami hingga hari ini.
                    </p>
                </div>

                <div class="relative max-w-4xl mx-auto pl-7 md:pl-0">
                    <div class="absolute left-2 md:left-1/2 top-2 bottom-2 md:-translate-x-1/2 w-0.5 bg-beige-300 pointer-events-none"></div>

                    <div class="relative flex flex-col md:flex-row md:items-start mb-10">
                        <div class="w-full md:w-1/2 md:pr-10 text-left md:text-right">
                            <span class="font-heading text-lg font-bold text-coffee-700 tabular-nums block mb-1">2016</span>
                            <h3 class="font-heading text-xl font-semibold text-coffee-950 leading-snug mb-2">
                                Kedai Pertama Dibuka
                            </h3>
                            <p class="text-sm text-ink-secondary leading-relaxed max-w-md md:ml-auto">
                                Bermula dari keyakinan sederhana: secangkir seduhan jujur di penghujung hari dapat mengubah lelah perjalanan menjadi jeda yang tenang.
                            </p>
                        </div>
                        <span class="absolute -left-7 md:left-1/2 top-1.5 md:-translate-x-1/2 w-4 h-4 rounded-full bg-coffee-800 ring-4 ring-cream-100" aria-hidden="true"></span>
                        <div class="hidden md:block md:w-1/2 md:pl-10"></div>
                    </div>

                    <div class="relative flex flex-col md:flex-row md:items-start mb-10">
                        <div class="hidden md:block md:w-1/2 md:pr-10"></div>
                        <span class="absolute -left-7 md:left-1/2 top-1.5 md:-translate-x-1/2 w-4 h-4 rounded-full bg-coffee-800 ring-4 ring-cream-100" aria-hidden="true"></span>
                        <div class="w-full md:w-1/2 md:pl-10 text-left">
                            <span class="font-heading text-lg font-bold text-coffee-700 tabular-nums block mb-1">2022</span>
                            <h3 class="font-heading text-xl font-semibold text-coffee-950 leading-snug mb-2">
                                Ruang Bertemu &amp; Bersandar
                            </h3>
                            <p class="text-sm text-ink-secondary leading-relaxed max-w-md">
                                JelangPulang berkembang menjadi ruang teduh tempat kopi berkualitas, suasana hangat, dan percakapan bersahaja bertemu setiap petang.
                            </p>
                        </div>
                    </div>

                    <div class="relative flex flex-col md:flex-row md:items-start">
                        <div class="w-full md:w-1/2 md:pr-10 text-left md:text-right">
                            <span class="font-heading text-lg font-bold text-coffee-700 tabular-nums block mb-1">2026</span>
                            <h3 class="font-heading text-xl font-semibold text-coffee-950 leading-snug mb-2">
                                Terus Tumbuh Bersama
                            </h3>
                            <p class="text-sm text-ink-secondary leading-relaxed max-w-md md:ml-auto">
                                Kini kami menghadirkan pemesanan mandiri yang ringkas agar pengunjung bisa memesan langsung dari meja tanpa antre panjang.
                            </p>
                        </div>
                        <span class="absolute -left-7 md:left-1/2 top-1.5 md:-translate-x-1/2 w-4 h-4 rounded-full bg-coffee-800 ring-4 ring-cream-100" aria-hidden="true"></span>
                        <div class="hidden md:block md:w-1/2 md:pl-10"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="w-full bg-surface py-14 lg:py-16 border-b border-beige-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-6 space-y-5">
                <h2 class="font-heading text-2xl sm:text-3xl font-semibold text-coffee-950 leading-tight tracking-tight">
                    Mengapa kita butuh jeda di jelang sore?
                </h2>
                <div class="space-y-4 text-ink-secondary text-sm sm:text-base leading-relaxed">
                    <p>
                        Bagi kami, petang bukan penanda hari yang berakhir tergesa-gesa. Sore adalah waktu transisi saat matahari mulai condong, kesempatan untuk menarik napas dan menata kembali pikiran sebelum tiba di rumah.
                    </p>
                    <p>
                        Kami merancang karakter sangrai medium-dark yang lembut dan nyaman dinikmati setelah seharian bekerja, bersama pilihan minuman non-kopi yang tetap bersahabat di malam hari.
                    </p>
                </div>

                <blockquote class="bg-beige-200/65 rounded-card p-5 border border-beige-300 space-y-2">
                    <p class="text-sm sm:text-base text-coffee-950 leading-relaxed">
                        "Jangan bawa pulang penat kerja ke meja makan keluarga. Beri jeda sejenak di sini sambil menikmati secangkir seduhan hangat."
                    </p>
                    <footer class="text-xs font-semibold text-coffee-700">
                        Catatan Kedai JelangPulang
                    </footer>
                </blockquote>
            </div>

            <div class="lg:col-span-6">
                <div class="rounded-modal overflow-hidden bg-cream-100 border border-beige-200 shadow-card">
                    <div class="aspect-[4/3] w-full overflow-hidden">
                        <img src="{{ asset('images/about/slow-bar.webp') }}"
                             alt="Dua cangkir latte dan segelas kopi hitam dingin di atas meja kayu"
                             width="800"
                             height="600"
                             loading="lazy"
                             decoding="async"
                             class="w-full h-full object-cover">
                    </div>
                    <div class="p-5 bg-cream-100 border-t border-beige-200 flex items-center justify-between gap-4">
                        <div>
                            <h3 class="font-heading text-base font-semibold text-coffee-950">Seduhan Hangat &amp; Dingin</h3>
                            <p class="text-xs text-ink-secondary mt-0.5">Disajikan sesuai selera Anda setelah jam kerja berakhir.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-16">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
            <h2 class="font-heading text-2xl sm:text-3xl font-semibold text-coffee-950 leading-tight tracking-tight">
                Empat Pondasi Tiap Cangkir
            </h2>
            <p class="text-sm text-ink-secondary max-w-md">
                Prinsip sederhana yang kami jaga dalam setiap racikan menu dan tata ruang kedai.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-8 border-t border-beige-200 pt-8">
            <div class="flex items-start gap-4 pb-6 border-b border-beige-200">
                <span class="font-heading text-2xl font-bold text-coffee-700 tabular-nums shrink-0">01</span>
                <div>
                    <h3 class="font-heading text-lg font-semibold text-coffee-950">Sangrai Bersahabat</h3>
                    <p class="text-sm text-ink-secondary mt-1 leading-relaxed">
                        Profil sangrai lembut yang tetap nyaman dinikmati pada sore hari sebelum makan malam.
                    </p>
                </div>
            </div>

            <div class="flex items-start gap-4 pb-6 border-b border-beige-200">
                <span class="font-heading text-2xl font-bold text-coffee-700 tabular-nums shrink-0">02</span>
                <div>
                    <h3 class="font-heading text-lg font-semibold text-coffee-950">Biji Kopi Nusantara</h3>
                    <p class="text-sm text-ink-secondary mt-1 leading-relaxed">
                        Mengolah biji kopi pilihan Nusantara menjadi house blend harian yang konsisten rasanya.
                    </p>
                </div>
            </div>

            <div class="flex items-start gap-4 pb-6 border-b border-beige-200 md:border-b-0 md:pb-0">
                <span class="font-heading text-2xl font-bold text-coffee-700 tabular-nums shrink-0">03</span>
                <div>
                    <h3 class="font-heading text-lg font-semibold text-coffee-950">Ruang Tanpa Buru-Buru</h3>
                    <p class="text-sm text-ink-secondary mt-1 leading-relaxed">
                        Meja duduk yang lega, stopkontak yang mudah dijangkau, dan pencahayaan hangat untuk melepas lelah.
                    </p>
                </div>
            </div>

            <div class="flex items-start gap-4">
                <span class="font-heading text-2xl font-bold text-coffee-700 tabular-nums shrink-0">04</span>
                <div>
                    <h3 class="font-heading text-lg font-semibold text-coffee-950">Menu Mengikuti Waktu</h3>
                    <p class="text-sm text-ink-secondary mt-1 leading-relaxed">
                        Tersedia kopi segar untuk penyemangat sore sekaligus teh, cokelat, dan susu hangat bebas kafein untuk malam hari.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="w-full bg-surface py-14 lg:py-16 border-y border-beige-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="max-w-2xl">
                <h2 class="font-heading text-2xl sm:text-3xl font-semibold text-coffee-950 leading-tight tracking-tight">
                    Sudut Nyaman untuk Setiap Alasan Singgah
                </h2>
                <p class="text-sm text-ink-secondary mt-1.5">
                    Pilih tempat duduk yang paling cocok, baik untuk menyelesaikan tugas maupun berbincang santai.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <article class="rounded-card overflow-hidden bg-cream-100 border border-beige-200 shadow-card flex flex-col">
                    <div class="aspect-[4/3] w-full overflow-hidden">
                        <img src="{{ asset('images/about/ruang-kerja.webp') }}"
                             alt="Meja kayu dan bar seduh di ruang dalam JelangPulang"
                             width="800"
                             height="600"
                             loading="lazy"
                             decoding="async"
                             class="w-full h-full object-cover">
                    </div>
                    <div class="p-5 space-y-1.5">
                        <span class="text-xs font-semibold text-coffee-700 block">Area Meja Kerja</span>
                        <h3 class="font-heading text-lg font-semibold text-coffee-950">Fokus Menyelesaikan Tugas</h3>
                        <p class="text-sm text-ink-secondary leading-relaxed">
                            Meja kayu yang lapang dengan stopkontak dan koneksi Wi-Fi kedai agar pekerjaan tuntas sebelum pulang.
                        </p>
                    </div>
                </article>

                <article class="rounded-card overflow-hidden bg-cream-100 border border-beige-200 shadow-card flex flex-col">
                    <div class="aspect-[4/3] w-full overflow-hidden">
                        <img src="{{ asset('images/about/teras-senja.webp') }}"
                             alt="Sudut duduk santai dengan tanaman hijau dan cahaya hangat"
                             width="800"
                             height="600"
                             loading="lazy"
                             decoding="async"
                             class="w-full h-full object-cover">
                    </div>
                    <div class="p-5 space-y-1.5">
                        <span class="text-xs font-semibold text-coffee-700 block">Sudut Santai &amp; Teras</span>
                        <h3 class="font-heading text-lg font-semibold text-coffee-950">Duduk Tenang Tanpa Tergesa</h3>
                        <p class="text-sm text-ink-secondary leading-relaxed">
                            Tempat berbincang santai bersama kawan atau menikmati segelas Kopi Jelang Pulang di penghujung sore.
                        </p>
                    </div>
                </article>
            </div>

            <blockquote class="p-6 rounded-card bg-beige-200/70 border border-beige-300 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <p class="text-sm sm:text-base text-coffee-950 leading-relaxed max-w-3xl">
                    "Kami tidak ingin menyuguhkan kopi yang terasa rumit dengan jargon. Kami hanya ingin setiap cangkir terasa seperti sapaan hangat di akhir hari yang panjang."
                </p>
                <footer class="text-xs font-semibold text-coffee-700 shrink-0">
                    Tim Barista JelangPulang
                </footer>
            </blockquote>
        </div>
    </section>

    <section class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-16">
        <div class="rounded-modal bg-coffee-950 text-surface p-8 md:p-14">
            <div class="max-w-3xl space-y-4">
                <h2 class="font-heading text-3xl sm:text-4xl font-semibold text-surface leading-tight tracking-tight">
                    Sebelum arah pulangmu, singgahlah sejenak.
                </h2>
                <p class="text-sm sm:text-base text-cream-100 leading-relaxed max-w-xl">
                    Kunjungi kami di {{ $storeAddress }} ({{ $storeHours }}) untuk melepas lelah dengan secangkir seduhan hangat.
                </p>
                <div class="pt-2 flex flex-wrap items-center gap-3">
                    <a href="{{ route('catalog.index') }}"
                       class="min-h-11 inline-flex items-center justify-center px-6 py-3 rounded-full bg-beige-200 text-coffee-950 text-sm font-semibold hover:bg-cream-100 transition-colors motion-reduce:transition-none">
                        Lihat Katalog Menu
                    </a>
                    <a href="{{ route('contact') }}"
                       class="min-h-11 inline-flex items-center justify-center px-6 py-3 rounded-full border border-beige-300 text-surface text-sm font-semibold hover:bg-coffee-800 transition-colors motion-reduce:transition-none">
                        Petunjuk Arah &amp; Kontak
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-customer-layout>
