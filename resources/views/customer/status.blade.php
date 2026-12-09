<x-customer-layout>
    <x-slot:title>Status Pesanan - {{ $order->order_no }}</x-slot:title>

    @php
        $parentItems = $order->items->whereNull('parent_id');
    @endphp

    <div x-data="orderTracker(@js($order->order_no), @js($order->status), @js(!empty($order->payment_proof)), @js($order->cancel_reason ?? ''))" class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <header class="bg-surface rounded-card p-6 shadow-card border border-beige-200 mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-medium text-ink-secondary">Nomor Pesanan</p>
                    <h1 class="font-heading text-2xl sm:text-3xl font-bold text-coffee-950 tabular-nums mt-0.5">{{ $order->order_no }}</h1>
                    <p class="text-xs text-ink-secondary mt-1">
                        Pemesan: <strong class="font-semibold text-ink">{{ $order->customer_name }}</strong>
                        @if($order->tableLabel() !== 'Takeaway')
                            <span aria-hidden="true" class="mx-1">&middot;</span>
                            Lokasi: <strong class="font-semibold text-coffee-800">{{ $order->tableLabel() }}</strong>
                        @endif
                    </p>
                </div>

                <div aria-live="polite"
                     class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-semibold shrink-0 self-start sm:self-center"
                     :class="{
                        'bg-beige-200 text-coffee-950': currentStatus === 'menunggu_verifikasi',
                        'bg-coffee-800 text-surface': currentStatus === 'diproses',
                        'bg-success text-surface': currentStatus === 'selesai',
                        'bg-danger text-surface': currentStatus === 'dibatalkan'
                     }">
                    <span x-text="statusLabel">{{ match($order->status) { 'diproses' => 'Sedang Diracik', 'selesai' => 'Siap Diambil / Selesai', 'dibatalkan' => 'Dibatalkan', default => 'Menunggu Verifikasi' } }}</span>
                </div>
            </div>
        </header>

        <div x-cloak
             x-show="currentStatus === 'dibatalkan'"
             role="alert"
             class="bg-cream-100 text-ink rounded-card p-5 mb-6 shadow-card border border-danger/40 space-y-3">
            <div class="flex items-center gap-2.5 text-danger">
                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" />
                    <path d="m15 9-6 6" />
                    <path d="m9 9 6 6" />
                </svg>
                <h2 class="font-heading text-lg font-semibold">Pesanan Dibatalkan</h2>
            </div>
            <p class="text-xs text-ink-secondary leading-relaxed" x-text="cancelReason || 'Pesanan dibatalkan oleh kasir atau telah melewati batas waktu pembayaran.'"></p>

            @if($order->payment_method === 'qris' && (!$order->expired_at || $order->expired_at->isFuture()))
                <a href="{{ route('order.payment', $order->order_no) }}"
                   class="min-h-11 inline-flex items-center justify-center px-5 py-2 rounded-full bg-danger text-surface text-xs font-semibold hover:opacity-90 transition-opacity motion-reduce:transition-none">
                    Unggah Ulang Bukti Bayar
                </a>
            @endif
        </div>

        @if($order->payment_method === 'qris')
            <div @if(!empty($order->payment_proof) || $order->isDibatalkan()) x-cloak @endif
                 x-show="currentStatus === 'menunggu_verifikasi' && !hasProof"
                 role="alert"
                 class="bg-beige-200 text-coffee-950 rounded-card p-5 mb-6 shadow-card border border-beige-300 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1">
                    <h2 class="font-heading text-base font-semibold text-coffee-950">Bukti Transfer Belum Diunggah</h2>
                    <p class="text-xs text-ink">Selesaikan pembayaran QRIS agar pesanan Anda segera diproses kasir.</p>
                </div>
                <a href="{{ route('order.payment', $order->order_no) }}"
                   class="min-h-11 inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 transition-colors motion-reduce:transition-none shrink-0">
                    Buka QRIS &amp; Unggah
                </a>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <section aria-labelledby="status-progress-heading" class="lg:col-span-7 bg-surface rounded-card p-6 shadow-card border border-beige-200">
                <h2 id="status-progress-heading" class="font-heading text-xl font-semibold text-coffee-950 mb-6">Progres Pesanan Anda</h2>

            <ol class="relative pl-7 border-l-2 border-beige-200 space-y-7">
                <li class="relative">
                    <span class="absolute -left-[39px] top-0 w-7 h-7 rounded-full flex items-center justify-center text-xs font-semibold tabular-nums"
                          :class="['menunggu_verifikasi', 'diproses', 'selesai'].includes(currentStatus) ? 'bg-coffee-800 text-surface' : 'bg-beige-200 text-coffee-950'">
                        1
                    </span>
                    <h3 class="font-heading text-base font-semibold text-coffee-950">Pesanan Diterima Sistem</h3>
                    <p class="text-xs text-ink-secondary mt-0.5 leading-relaxed">
                        @if($order->payment_method === 'qris')
                            Menunggu verifikasi bukti transfer QRIS oleh kasir.
                        @else
                            Menunggu konfirmasi penerimaan tunai di meja kasir.
                        @endif
                    </p>
                </li>

                <li class="relative">
                    <span class="absolute -left-[39px] top-0 w-7 h-7 rounded-full flex items-center justify-center text-xs font-semibold tabular-nums"
                          :class="['diproses', 'selesai'].includes(currentStatus) ? 'bg-coffee-800 text-surface' : 'bg-cream-100 border border-beige-300 text-ink-secondary'">
                        2
                    </span>
                    <h3 class="font-heading text-base font-semibold"
                        :class="['diproses', 'selesai'].includes(currentStatus) ? 'text-coffee-950' : 'text-ink-secondary'">
                        Sedang Diracik Barista
                    </h3>
                    <p class="text-xs text-ink-secondary mt-0.5 leading-relaxed">
                        Pembayaran sudah terverifikasi lunas. Barista sedang menyiapkan pesanan Anda dengan segar.
                    </p>
                </li>

                <li class="relative">
                    <span class="absolute -left-[39px] top-0 w-7 h-7 rounded-full flex items-center justify-center text-xs font-semibold tabular-nums"
                          :class="currentStatus === 'selesai' ? 'bg-success text-surface' : 'bg-cream-100 border border-beige-300 text-ink-secondary'">
                        3
                    </span>
                    <h3 class="font-heading text-base font-semibold"
                        :class="currentStatus === 'selesai' ? 'text-success' : 'text-ink-secondary'">
                        Pesanan Siap Diambil / Selesai
                    </h3>
                    <p class="text-xs text-ink-secondary mt-0.5 leading-relaxed">
                        Minuman dan camilan sudah siap disajikan di meja Anda atau diambil di bar kasir.
                    </p>
                </li>
            </ol>

            <div class="mt-8 pt-4 border-t border-beige-200 flex flex-wrap items-center justify-between gap-3 text-xs text-ink-secondary">
                <span x-text="isFinalStatus() ? 'Status pesanan sudah final.' : 'Pembaruan otomatis tiap 10 detik.'"></span>
                <button type="button"
                        @click="fetchStatus()"
                        :disabled="refreshing"
                        class="min-h-11 inline-flex items-center gap-1.5 px-3 py-2 rounded-full text-coffee-700 hover:text-coffee-950 hover:bg-cream-100 font-semibold disabled:opacity-60 transition-colors motion-reduce:transition-none">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8" />
                        <path d="M21 3v5h-5" />
                        <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16" />
                        <path d="M8 16H3v5" />
                    </svg>
                    <span x-text="refreshing ? 'Menyegarkan...' : 'Segarkan Sekarang'">Segarkan Sekarang</span>
                </button>
            </div>
            <p x-cloak x-show="fetchError" role="alert" class="text-xs text-danger mt-2" x-text="fetchError"></p>
            </section>

            <section aria-labelledby="status-summary-heading" class="lg:col-span-5 lg:sticky lg:top-24 bg-surface rounded-card p-6 shadow-card border border-beige-200 space-y-4">
                <h2 id="status-summary-heading" class="font-heading text-xl font-semibold text-coffee-950 pb-3 border-b border-beige-200">
                    Rincian Pesanan
                </h2>

            <div class="space-y-3">
                @foreach($parentItems as $item)
                    <div class="flex items-start justify-between gap-3 text-xs pb-3 border-b border-beige-200/70 last:border-b-0 last:pb-0">
                        <div class="space-y-0.5 min-w-0">
                            <p class="font-semibold text-ink text-sm leading-snug">
                                {{ $item->qty }}x {{ $item->product_name }}@if(!empty($item->variant) && in_array($item->variant, ['ice', 'hot'])) ({{ $item->variant === 'ice' ? 'Ice' : 'Hot' }})@endif
                            </p>
                            @if(isset($item->options['sweetness']) || (isset($item->options['ice_level']) && $item->variant === 'ice'))
                                <p class="text-[11px] text-ink-secondary">
                                    @php
                                        $parts = [];
                                        if (isset($item->options['sweetness'])) {
                                            $parts[] = match($item->options['sweetness']) {
                                                'no_sugar' => 'No Sugar',
                                                'less_sugar', 'less' => 'Less Sugar',
                                                'normal' => 'Normal',
                                                default => ucwords(str_replace('_', ' ', $item->options['sweetness'])),
                                            };
                                        }
                                        if (isset($item->options['ice_level']) && $item->variant === 'ice') {
                                            $parts[] = ucwords(str_replace('_', ' ', $item->options['ice_level']));
                                        }
                                    @endphp
                                    {{ implode(' · ', $parts) }}
                                </p>
                            @endif
                            @if($item->addOns->isNotEmpty())
                                <p class="text-[11px] text-coffee-700 font-medium">
                                    Tambahan: {{ $item->addOns->pluck('product_name')->join(', ') }}
                                </p>
                            @endif
                            @if($item->note)
                                <p class="text-ink-secondary text-[11px]">Catatan: "{{ $item->note }}"</p>
                            @endif
                        </div>
                        <span class="font-body text-sm font-semibold text-ink tabular-nums shrink-0">Rp {{ number_format($item->subtotal + $item->addOns->sum('subtotal'), 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <div class="pt-3 border-t border-beige-200 flex items-baseline justify-between gap-3">
                <span class="text-sm font-medium text-ink-secondary">Total Tagihan</span>
                <span class="font-heading text-2xl font-bold text-coffee-800 tabular-nums">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
            </section>
        </div>

    </div>

    @push('scripts')
    <script>
        function orderTracker(orderNo, initialStatus, initialHasProof, initialCancelReason) {
            return {
                currentStatus: initialStatus,
                hasProof: Boolean(initialHasProof),
                statusLabel: 'Menunggu Verifikasi',
                cancelReason: initialCancelReason || '',
                refreshing: false,
                fetchError: '',
                intervalId: null,

                init() {
                    this.updateLabel(this.currentStatus);

                    if (!this.isFinalStatus()) {
                        this.intervalId = setInterval(() => {
                            this.fetchStatus();
                        }, 10000);
                    }
                },

                isFinalStatus() {
                    return ['selesai', 'dibatalkan'].includes(this.currentStatus);
                },

                stopPolling() {
                    if (this.intervalId) {
                        clearInterval(this.intervalId);
                        this.intervalId = null;
                    }
                },

                updateLabel(status) {
                    const map = {
                        'menunggu_verifikasi': 'Menunggu Verifikasi',
                        'diproses': 'Sedang Diracik',
                        'selesai': 'Siap Diambil / Selesai',
                        'dibatalkan': 'Dibatalkan'
                    };
                    this.statusLabel = map[status] || status;
                },

                async fetchStatus() {
                    if (this.refreshing) return;
                    this.refreshing = true;
                    this.fetchError = '';

                    try {
                        const res = await fetch(`/api/pesanan/${encodeURIComponent(orderNo)}/status`, {
                            headers: { 'Accept': 'application/json' },
                        });
                        if (!res.ok) throw new Error('HTTP error');

                        const data = await res.json();
                        if (data && data.status) {
                            this.currentStatus = data.status;
                            this.statusLabel = data.status_label;
                            this.hasProof = Boolean(data.has_proof);
                            this.cancelReason = data.cancel_reason || '';

                            if (this.isFinalStatus()) {
                                this.stopPolling();
                            }
                        }
                    } catch {
                        this.fetchError = 'Gagal memuat pembaruan status. Coba beberapa saat lagi.';
                    } finally {
                        this.refreshing = false;
                    }
                }
            };
        }
    </script>
    @endpush
</x-customer-layout>
