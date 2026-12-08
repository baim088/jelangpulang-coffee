<x-customer-layout>
    <x-slot:title>Pembayaran QRIS - {{ $order->order_no }}</x-slot:title>

    @php
        $qrisSrc = str_starts_with($qrisImage, 'http') ? $qrisImage : asset(ltrim($qrisImage, '/'));
        $isInitiallyExpired = (bool) $order->expired_at?->isPast();
    @endphp

    <div x-data="paymentTimer(@js($order->expired_at?->toIso8601String()), @js($isInitiallyExpired))" class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        @if($errors->any())
            <div role="alert" class="mb-6 p-4 rounded-card bg-danger text-surface flex items-start gap-3">
                <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" x2="12" y1="8" y2="12" />
                    <line x1="12" x2="12.01" y1="16" y2="16" />
                </svg>
                <div class="text-sm space-y-1">
                    <p class="font-semibold">Bukti pembayaran belum dapat dikirim</p>
                    <ul class="list-disc list-inside text-xs space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <header class="mb-6 pb-4 border-b border-beige-200 flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="font-heading text-2xl sm:text-3xl font-bold text-coffee-950 tracking-tight leading-tight">
                    Pembayaran QRIS
                </h1>
                <p class="text-sm text-ink-secondary mt-1">
                    Nomor pesanan: <span class="font-semibold text-coffee-950 tabular-nums">{{ $order->order_no }}</span>
                </p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-beige-200 text-coffee-950 text-xs font-semibold">
                {{ $isInitiallyExpired ? 'Kedaluwarsa' : 'Menunggu Bukti' }}
            </span>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            <div class="lg:col-span-7 lg:col-start-6 lg:row-start-1 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <section aria-labelledby="payment-total-heading" class="bg-surface rounded-card p-5 shadow-card border border-beige-200 flex flex-col justify-between">
                    <h2 id="payment-total-heading" class="text-xs font-medium text-ink-secondary">Total Tagihan</h2>
                    <div class="font-heading text-2xl sm:text-3xl font-bold text-coffee-800 tabular-nums mt-2 whitespace-nowrap">
                        Rp {{ number_format($order->total, 0, ',', '.') }}
                    </div>
                    <p class="text-xs text-ink-secondary mt-2 leading-relaxed">
                        Nominal transfer harus persis hingga digit terakhir.
                    </p>
                </section>

                <section aria-labelledby="payment-timer-heading" class="bg-surface rounded-card p-5 shadow-card border border-beige-200 flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-1.5 text-coffee-800">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="13" r="8" />
                                <path d="M12 9v4l2 2" />
                                <path d="M5 3 2 6" />
                                <path d="m22 6-3-3" />
                                <path d="M10 2h4" />
                            </svg>
                            <h2 id="payment-timer-heading" class="text-xs font-medium text-ink-secondary">Batas Waktu</h2>
                        </div>
                    </div>
                    <div class="font-heading text-2xl sm:text-3xl font-bold tabular-nums mt-2"
                         :class="isExpired ? 'text-danger' : 'text-coffee-800'"
                         x-text="timeLeftFormatted">
                        {{ $isInitiallyExpired ? 'Kedaluwarsa' : '30:00' }}
                    </div>
                    <p class="text-xs text-ink-secondary mt-2 leading-relaxed">
                        Unggah bukti transfer sebelum pesanan kedaluwarsa otomatis.
                    </p>
                </section>
            </div>

            <section aria-labelledby="payment-qris-heading" class="lg:col-span-5 lg:col-start-1 lg:row-start-1 lg:row-span-2 bg-surface rounded-card p-6 shadow-card border border-beige-200 text-center">
                <h2 id="payment-qris-heading" class="font-heading text-xl font-semibold text-coffee-950 mb-4">
                    QRIS JelangPulang
                </h2>

                <div class="p-4 bg-white rounded-card border border-beige-200 inline-block mx-auto mb-4">
                    <img src="{{ $qrisSrc }}"
                         alt="Kode QRIS JelangPulang"
                         width="256"
                         height="256"
                         fetchpriority="high"
                         decoding="async"
                         class="w-56 h-56 sm:w-64 sm:h-64 object-contain mx-auto">
                </div>

                <p class="text-xs text-ink-secondary max-w-xs mx-auto leading-relaxed">
                    Pindai kode QRIS di atas memakai aplikasi e-wallet atau mobile banking pilihan Anda.
                </p>
            </section>

            <div class="lg:col-span-7 lg:col-start-6 lg:row-start-2 space-y-4">
                <section aria-labelledby="payment-upload-heading" class="bg-surface rounded-card p-6 shadow-card border border-beige-200">
                    <div class="flex items-center gap-2.5 mb-4 pb-3 border-b border-beige-200">
                        <svg class="w-5 h-5 text-coffee-800 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                            <polyline points="17 8 12 3 7 8" />
                            <line x1="12" x2="12" y1="3" y2="15" />
                        </svg>
                        <h2 id="payment-upload-heading" class="font-heading text-xl font-semibold text-coffee-950">Unggah Bukti Transfer</h2>
                    </div>

                    <div x-cloak x-show="isExpired" role="alert" class="mb-4 p-4 rounded-card bg-cream-100 border border-danger/40 text-sm text-ink space-y-2">
                        <p class="font-semibold text-danger">Waktu pembayaran telah berakhir</p>
                        <p class="text-xs text-ink-secondary leading-relaxed">
                            Pesanan ini sudah melewati batas waktu pembayaran. Silakan buat pesanan baru dari katalog menu.
                        </p>
                        <a href="{{ route('catalog.index') }}"
                           class="min-h-11 inline-flex items-center justify-center px-5 py-2 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 transition-colors motion-reduce:transition-none">
                            Kembali ke Katalog
                        </a>
                    </div>

                    <form method="POST"
                          action="{{ route('order.upload_proof', $order->order_no) }}"
                          enctype="multipart/form-data"
                          x-data="{ submitting: false, fileName: '' }"
                          @submit="if (isExpired || submitting) { $event.preventDefault(); return; } submitting = true"
                          class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-sm font-medium text-ink mb-2" for="payment_proof">
                                Pilih tangkapan layar atau foto bukti <span class="text-xs font-normal text-ink-secondary">(JPG/PNG, maks. 2 MB)</span>
                            </label>
                            <input type="file"
                                   id="payment_proof"
                                   name="payment_proof"
                                   accept="image/png, image/jpeg, image/jpg"
                                   required
                                   :disabled="isExpired"
                                   @change="fileName = $event.target.files[0]?.name || ''"
                                   class="w-full min-h-11 text-xs text-ink file:mr-4 file:min-h-9 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-coffee-800 file:text-surface hover:file:bg-coffee-950 file:cursor-pointer p-2 rounded-input bg-cream-100 border border-beige-200 focus:border-coffee-800 focus-visible:outline-2 focus-visible:outline-coffee-800 disabled:opacity-60 transition-colors motion-reduce:transition-none">
                            <p x-cloak x-show="fileName" class="text-xs text-coffee-700 mt-1.5">
                                File terpilih: <span class="font-medium text-ink" x-text="fileName"></span>
                            </p>
                            @error('payment_proof')
                                <p class="text-danger text-xs mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                                :disabled="submitting || isExpired"
                                class="w-full min-h-11 py-3 px-6 rounded-full bg-coffee-800 text-surface text-sm font-semibold hover:bg-coffee-950 active:bg-coffee-950 disabled:opacity-60 transition-colors motion-reduce:transition-none text-center">
                            <span x-text="submitting ? 'Mengunggah Bukti...' : 'Kirim Bukti Pembayaran'">Kirim Bukti Pembayaran</span>
                        </button>
                    </form>
                </section>

                <div class="text-center">
                    <a href="{{ route('order.status', $order->order_no) }}"
                       class="min-h-11 inline-flex items-center justify-center px-4 py-2 text-xs font-semibold text-coffee-700 hover:text-coffee-950 underline underline-offset-4 transition-colors motion-reduce:transition-none">
                        Sudah pernah unggah? Cek status pesanan di sini
                    </a>
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
    <script>
        function paymentTimer(expiredAtString, initiallyExpired) {
            return {
                isExpired: Boolean(initiallyExpired),
                timeLeftFormatted: initiallyExpired ? 'Kedaluwarsa' : '30:00',
                intervalId: null,

                init() {
                    if (this.isExpired || !expiredAtString) return;
                    const expiredTime = new Date(expiredAtString).getTime();

                    const update = () => {
                        const now = Date.now();
                        const distance = expiredTime - now;

                        if (distance <= 0) {
                            this.isExpired = true;
                            this.timeLeftFormatted = 'Kedaluwarsa';
                            if (this.intervalId) {
                                clearInterval(this.intervalId);
                                this.intervalId = null;
                            }
                            return;
                        }

                        const totalSeconds = Math.floor(distance / 1000);
                        const minutes = Math.floor(totalSeconds / 60);
                        const seconds = totalSeconds % 60;

                        this.timeLeftFormatted = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
                    };

                    update();
                    if (!this.isExpired) {
                        this.intervalId = setInterval(update, 1000);
                    }
                }
            };
        }
    </script>
    @endpush
</x-customer-layout>
