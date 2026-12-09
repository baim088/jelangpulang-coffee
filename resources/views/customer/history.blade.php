<x-customer-layout>
    <x-slot:title>Riwayat Pesanan - JelangPulang</x-slot:title>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if($errors->any())
            <div role="alert" class="mb-6 p-4 rounded-card bg-danger text-surface flex items-start gap-3">
                <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" x2="12" y1="8" y2="12" />
                    <line x1="12" x2="12.01" y1="16" y2="16" />
                </svg>
                <div class="text-sm space-y-1">
                    <p class="font-semibold">Terjadi kendala pada permintaan Anda</p>
                    <ul class="list-disc list-inside text-xs space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="mb-8 pb-4 border-b border-beige-200 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="font-heading text-2xl sm:text-3xl lg:text-4xl font-bold text-coffee-950 tracking-tight leading-tight">
                    Riwayat Pesanan Saya
                </h1>
                <p class="text-sm text-ink-secondary mt-1">
                    Daftar transaksi kopi Anda di JelangPulang.
                </p>
            </div>
            <a href="{{ route('catalog.index') }}"
               class="min-h-11 inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 active:bg-coffee-950 transition-colors motion-reduce:transition-none">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" />
                    <path d="M12 5v14" />
                </svg>
                <span>Pesan Lagi</span>
            </a>
        </div>

        @if($orders->isEmpty())
            <div class="text-center py-16 px-6 bg-surface rounded-modal border border-beige-200 shadow-card">
                <svg class="w-12 h-12 mx-auto text-coffee-700 mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                    <path d="M3 3v5h5" />
                    <path d="M12 7v5l4 2" />
                </svg>
                <h2 class="font-heading text-xl font-semibold text-coffee-950">Belum Ada Riwayat Pesanan</h2>
                <p class="text-sm text-ink-secondary mt-1">Anda belum pernah melakukan pemesanan.</p>
                <a href="{{ route('catalog.index') }}"
                   class="min-h-11 inline-flex items-center justify-center mt-6 px-6 py-2.5 rounded-full bg-coffee-800 text-surface text-sm font-semibold hover:bg-coffee-950 active:bg-coffee-950 transition-colors motion-reduce:transition-none">
                    Mulai Pesan Sekarang
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($orders as $order)
                    @php
                        $mainItems = $order->items->whereNull('parent_id');
                        $displayItems = $mainItems->isNotEmpty() ? $mainItems : $order->items;
                        $paymentLabel = match($order->payment_method) {
                            'qris' => 'QRIS',
                            'cash', 'tunai' => 'Tunai',
                            default => ucfirst($order->payment_method),
                        };
                        $statusBadge = match($order->status) {
                            'menunggu_verifikasi' => [
                                'label' => $order->needsQrisProof() ? 'Menunggu Pembayaran' : 'Menunggu Verifikasi',
                                'class' => 'bg-beige-200 text-coffee-950',
                            ],
                            'diproses' => [
                                'label' => 'Sedang Diracik',
                                'class' => 'bg-coffee-800 text-surface',
                            ],
                            'selesai' => [
                                'label' => 'Selesai',
                                'class' => 'bg-success text-surface',
                            ],
                            'dibatalkan' => [
                                'label' => 'Dibatalkan',
                                'class' => 'bg-danger text-surface',
                            ],
                            default => [
                                'label' => ucfirst(str_replace('_', ' ', $order->status)),
                                'class' => 'bg-beige-200 text-coffee-950',
                            ],
                        };
                    @endphp
                    <article class="bg-surface rounded-card p-5 shadow-card border border-beige-200 flex flex-col justify-between gap-4">
                        <div class="space-y-2 min-w-0">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <span class="font-heading text-lg font-semibold text-coffee-950 tabular-nums block">{{ $order->order_no }}</span>
                                    <span class="text-xs text-ink-secondary tabular-nums">{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold shrink-0 {{ $statusBadge['class'] }}">
                                    {{ $statusBadge['label'] }}
                                </span>
                            </div>

                            <p class="text-xs text-ink-secondary leading-relaxed">
                                {{ $displayItems->pluck('product_name')->take(3)->join(', ') }}
                                @if($displayItems->count() > 3) dkk. @endif
                            </p>
                        </div>

                        <div class="pt-3 border-t border-beige-200 flex items-center justify-between gap-3">
                            <div class="text-xs text-ink-secondary tabular-nums">
                                <span>{{ $paymentLabel }}</span>
                                <span aria-hidden="true" class="mx-1">&bull;</span>
                                <span class="font-semibold text-sm text-coffee-950">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                            </div>

                            <a href="{{ $order->needsQrisProof() ? route('order.payment', $order->order_no) : route('order.status', $order->order_no) }}"
                               class="min-h-11 inline-flex items-center justify-center px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-coffee-950 text-xs font-semibold hover:bg-beige-200 active:bg-beige-300 transition-colors motion-reduce:transition-none shrink-0">
                                Detail
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="pt-5">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</x-customer-layout>
