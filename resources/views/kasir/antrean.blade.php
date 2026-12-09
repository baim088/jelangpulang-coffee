<x-kasir-layout>
    <x-slot name="title">Antrean Pesanan Masuk - JelangPulang</x-slot>

    <div x-data="{
        previewModal: false,
        previewImg: '',
        previewOrderNo: '',
        previewTotal: '',
        cancelModal: false,
        cancelActionUrl: '',
        cancelOrderNo: '',
        verifyModal: false,
        verifyActionUrl: '',
        verifyOrderNo: '',
        verifyCustomerName: '',
        verifyMethod: '',
        verifyTotal: '',
        showCancelModal(url, no) {
            this.cancelActionUrl = url;
            this.cancelOrderNo = no;
            this.cancelModal = true;
        },
        showVerifyModal(url, no, customer, method, total) {
            this.verifyActionUrl = url;
            this.verifyOrderNo = no;
            this.verifyCustomerName = customer;
            this.verifyMethod = method;
            this.verifyTotal = total;
            this.verifyModal = true;
        },
        showProofModal(url, no, total) {
            this.previewImg = url;
            this.previewOrderNo = no;
            this.previewTotal = total;
            this.previewModal = true;
        }
    }"
    @keydown.escape.window="previewModal = false; cancelModal = false; verifyModal = false">

        @if($errors->has('cancel_reason'))
            <div role="alert" class="mb-6 p-4 rounded-card bg-surface border border-danger/40 text-ink shadow-card flex items-start gap-2.5 text-sm">
                <svg class="w-5 h-5 text-danger shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" x2="12" y1="8" y2="12" />
                    <line x1="12" x2="12.01" y1="16" y2="16" />
                </svg>
                <span>{{ $errors->first('cancel_reason') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">
            <div class="flex items-center gap-3 p-3.5 rounded-card border bg-surface text-ink border-beige-200 shadow-card">
                <div class="w-10 h-10 rounded-input flex items-center justify-center shrink-0 bg-cream-100 text-coffee-700">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 22h14" />
                        <path d="M5 2h14" />
                        <path d="M17 22v-4.172a2 2 0 0 0-.586-1.414L12 12l-4.414 4.414A2 2 0 0 0 7 17.828V22" />
                        <path d="M7 2v4.172a2 2 0 0 0 .586 1.414L12 12l4.414-4.414A2 2 0 0 0 17 6.172V2" />
                    </svg>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="text-xs font-medium text-ink-secondary truncate">Menunggu</span>
                    <span class="font-heading text-lg sm:text-xl font-bold tabular-nums leading-tight">{{ $metrics['menunggu'] }} Pesanan</span>
                </div>
            </div>

            <div class="flex items-center gap-3 p-3.5 rounded-card border bg-surface text-ink border-beige-200 shadow-card">
                <div class="w-10 h-10 rounded-input flex items-center justify-center shrink-0 bg-cream-100 text-coffee-800">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M17 8h1a4 4 0 1 1 0 8h-1" />
                        <path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z" />
                        <line x1="6" x2="6" y1="2" y2="4" />
                        <line x1="10" x2="10" y1="2" y2="4" />
                        <line x1="14" x2="14" y1="2" y2="4" />
                    </svg>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="text-xs font-medium text-ink-secondary truncate">Diproses</span>
                    <span class="font-heading text-lg sm:text-xl font-bold tabular-nums leading-tight">{{ $metrics['diproses'] }} Aktif</span>
                </div>
            </div>

            <div class="flex items-center gap-3 p-3.5 rounded-card border bg-surface text-ink border-beige-200 shadow-card">
                <div class="w-10 h-10 rounded-input flex items-center justify-center shrink-0 bg-cream-100 text-success">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="text-xs font-medium text-ink-secondary truncate">Selesai Hari Ini</span>
                    <span class="font-heading text-lg sm:text-xl font-bold tabular-nums leading-tight">{{ $metrics['selesai'] }}</span>
                </div>
            </div>

            <div class="flex items-center gap-3 p-3.5 rounded-card border bg-surface text-ink border-beige-200 shadow-card">
                <div class="w-10 h-10 rounded-input flex items-center justify-center shrink-0 bg-cream-100 text-danger">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <path d="m15 9-6 6" />
                        <path d="m9 9 6 6" />
                    </svg>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="text-xs font-medium text-ink-secondary truncate">Dibatalkan</span>
                    <span class="font-heading text-lg sm:text-xl font-bold tabular-nums leading-tight">{{ $metrics['dibatalkan'] }}</span>
                </div>
            </div>
        </div>

        <div class="mb-6">
            <div class="flex items-center gap-2 text-coffee-700 text-xs font-semibold">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                    <path d="M8 7h8" />
                    <path d="M8 11h8" />
                </svg>
                <span>Operasional Meja & POS</span>
            </div>
            <h1 class="font-heading text-2xl sm:text-3xl font-bold text-coffee-950 tracking-tight mt-1">Antrean Pesanan Masuk</h1>
            <p class="text-sm text-ink-secondary mt-0.5">Pantau pesanan self-order pelanggan dan verifikasi bukti pembayaran QRIS secara langsung.</p>
        </div>

        <div class="bg-surface rounded-card p-4 border border-beige-200 shadow-card flex flex-col gap-3.5 mb-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div data-live-results="tabs" class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('kasir.antrean', ['status' => 'all', 'search' => $search, 'dining' => $dining]) }}"
                       class="min-h-11 inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold transition-colors {{ $status === 'all' ? 'bg-coffee-800 text-surface' : 'bg-cream-100 text-ink-secondary hover:bg-beige-200 hover:text-coffee-950' }}">
                        Semua
                    </a>
                    <a href="{{ route('kasir.antrean', ['status' => 'menunggu_verifikasi', 'search' => $search, 'dining' => $dining]) }}"
                       class="min-h-11 inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold transition-colors tabular-nums {{ $status === 'menunggu_verifikasi' ? 'bg-coffee-800 text-surface' : 'bg-cream-100 text-ink-secondary hover:bg-beige-200 hover:text-coffee-950' }}">
                        @if($metrics['menunggu'] > 0)
                            <span class="w-2 h-2 rounded-full bg-warning shrink-0" aria-hidden="true"></span>
                        @endif
                        <span>Menunggu Verifikasi ({{ $metrics['menunggu'] }})</span>
                    </a>
                    <a href="{{ route('kasir.antrean', ['status' => 'diproses', 'search' => $search, 'dining' => $dining]) }}"
                       class="min-h-11 inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold transition-colors tabular-nums {{ $status === 'diproses' ? 'bg-coffee-800 text-surface' : 'bg-cream-100 text-ink-secondary hover:bg-beige-200 hover:text-coffee-950' }}">
                        Diproses ({{ $metrics['diproses'] }})
                    </a>
                    <a href="{{ route('kasir.antrean', ['status' => 'selesai', 'search' => $search, 'dining' => $dining]) }}"
                       class="min-h-11 inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold transition-colors {{ $status === 'selesai' ? 'bg-coffee-800 text-surface' : 'bg-cream-100 text-ink-secondary hover:bg-beige-200 hover:text-coffee-950' }}">
                        Selesai
                    </a>
                    <a href="{{ route('kasir.antrean', ['status' => 'dibatalkan', 'search' => $search, 'dining' => $dining]) }}"
                       class="min-h-11 inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold transition-colors {{ $status === 'dibatalkan' ? 'bg-coffee-800 text-surface' : 'bg-cream-100 text-ink-secondary hover:bg-beige-200 hover:text-coffee-950' }}">
                        Dibatalkan
                    </a>
                </div>

                <button type="button" onclick="window.location.reload()" class="min-h-11 inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 hover:bg-beige-200 transition-colors text-xs font-semibold text-coffee-950 shrink-0">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                        <path d="M3 3v5h5" />
                        <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16" />
                        <path d="M16 16h5v5" />
                    </svg>
                    <span>Segarkan</span>
                </button>
            </div>

            <form action="{{ route('kasir.antrean') }}" method="GET" data-live-search class="flex flex-col md:flex-row md:items-center gap-3 pt-3.5 border-t border-beige-200">
                <input type="hidden" name="status" value="{{ $status }}">

                <div class="flex-1 min-w-0 relative flex items-center">
                    <label for="antrean-search" class="sr-only">Cari nomor pesanan atau nama pemesan</label>
                    <svg class="w-4 h-4 absolute left-3.5 text-ink-secondary pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                    <input id="antrean-search" type="text" name="search" value="{{ $search }}"
                           placeholder="Cari No. Pesanan (misal JP-2612...) atau Nama Pemesan..."
                           class="w-full min-h-11 pl-10 pr-4 py-2.5 rounded-input bg-surface text-sm text-ink placeholder:text-ink-secondary focus:outline-none focus:ring-2 focus:ring-coffee-800 border border-beige-300">
                </div>

                <div class="w-full md:w-48 lg:w-52 shrink-0">
                    <label for="antrean-dining" class="sr-only">Filter lokasi pesanan</label>
                    <select id="antrean-dining" name="dining" onchange="this.form.submit()" class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink focus:outline-none focus:ring-2 focus:ring-coffee-800 border border-beige-300">
                        <option value="all" {{ $dining === 'all' ? 'selected' : '' }}>Semua Lokasi</option>
                        <option value="dine_in" {{ $dining === 'dine_in' ? 'selected' : '' }}>Dine-in (Meja)</option>
                        <option value="takeaway" {{ $dining === 'takeaway' ? 'selected' : '' }}>Takeaway</option>
                    </select>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <button type="submit" class="flex-1 md:flex-initial min-h-11 px-6 py-2.5 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 transition-colors">
                        Terapkan
                    </button>
                    <span data-live-results="reset" class="contents">
                        @if($search || $dining !== 'all')
                            <a href="{{ route('kasir.antrean', ['status' => $status]) }}"
                               aria-label="Reset filter"
                               class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full bg-cream-100 border border-beige-200 text-ink-secondary hover:bg-beige-200 hover:text-coffee-950 transition-colors shrink-0">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M18 6 6 18" />
                                    <path d="m6 6 12 12" />
                                </svg>
                            </a>
                        @endif
                    </span>
                </div>
            </form>
        </div>

        <div data-live-results="results">
        @if($orders->isEmpty())
            <div class="bg-surface rounded-card p-10 sm:p-12 text-center border border-beige-200 shadow-card flex flex-col items-center justify-center">
                <div class="w-14 h-14 rounded-full bg-cream-100 text-coffee-700 flex items-center justify-center mb-3">
                    <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="22 12 16 12 14 15 10 15 8 12 2 12" />
                        <path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z" />
                    </svg>
                </div>
                <h2 class="font-heading text-xl font-semibold text-coffee-950">Tidak ada pesanan ditemukan</h2>
                <p class="text-sm text-ink-secondary mt-1 max-w-sm">Belum ada pesanan yang sesuai dengan filter antrean yang dipilih saat ini.</p>
                @if($status !== 'all' || $search || $dining !== 'all')
                    <a href="{{ route('kasir.antrean') }}" class="mt-4 min-h-11 inline-flex items-center px-5 py-2.5 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 transition-colors">
                        Tampilkan Semua Antrean
                    </a>
                @endif
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-start">
                @foreach($orders as $order)
                    @php
                        $parentItems = $order->items->whereNull('parent_id')->values();
                        $previewLimit = 4;
                        $hasMoreItems = $parentItems->count() > $previewLimit;
                    @endphp
                    <div x-data="{ expanded: false }" class="bg-surface rounded-card p-5 border {{ $order->isMenungguVerifikasi() ? 'border-coffee-700' : 'border-beige-200' }} shadow-card flex flex-col justify-between">
                        <div class="flex flex-wrap items-start justify-between gap-3 pb-3 border-b border-beige-200">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-heading text-lg font-bold text-coffee-950 tabular-nums">{{ $order->order_no }}</span>
                                    @if($order->tableLabel() !== 'Takeaway')
                                        <span class="px-2.5 py-0.5 rounded-full bg-beige-200 text-coffee-950 text-xs font-semibold">
                                            {{ $order->tableLabel() }}
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-ink-secondary text-xs font-semibold">
                                            Takeaway
                                        </span>
                                    @endif

                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $order->channel === 'self_order' ? 'bg-beige-200 text-coffee-950' : 'bg-cream-100 text-ink-secondary' }}">
                                        {{ $order->channel === 'self_order' ? 'Self-Order' : 'Kasir Walk-in' }}
                                    </span>
                                </div>
                                <div class="flex flex-wrap items-center gap-1.5 mt-1.5 text-xs text-ink-secondary">
                                    <span class="font-semibold text-ink">{{ $order->customer_name }}</span>
                                    <span aria-hidden="true">·</span>
                                    <span class="tabular-nums">{{ $order->created_at->isoFormat('HH:mm') }} WIB ({{ $order->created_at->diffForHumans() }})</span>
                                </div>
                            </div>

                            <div class="shrink-0">
                                @if($order->isMenungguVerifikasi())
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-beige-200 text-coffee-950 text-xs font-semibold border border-warning">
                                        <span class="w-1.5 h-1.5 rounded-full bg-warning" aria-hidden="true"></span>
                                        <span>Menunggu Verifikasi</span>
                                    </span>
                                @elseif($order->isDiproses())
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-info text-surface text-xs font-semibold">
                                        <span>Diproses Barista</span>
                                    </span>
                                @elseif($order->isSelesai())
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-success text-surface text-xs font-semibold">
                                        <span>Selesai</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-danger text-surface text-xs font-semibold">
                                        <span>Dibatalkan</span>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="py-3 flex-1 flex flex-col gap-2.5">
                            @foreach($parentItems as $itemIndex => $item)
                                <div @if($itemIndex >= $previewLimit) x-show="expanded" x-cloak @endif class="flex items-start justify-between gap-3 text-xs">
                                    <div class="flex-1 min-w-0">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="font-bold text-coffee-800 tabular-nums">{{ $item->qty }}x</span>
                                            <span class="font-semibold text-ink">{{ $item->product_name }}</span>
                                            @if($item->variant)
                                                <span class="text-xs px-2 py-0.5 rounded-input bg-cream-100 border border-beige-200 text-coffee-950 font-medium">
                                                    {{ ucfirst(strtolower($item->variant)) }}
                                                </span>
                                            @endif
                                        </div>

                                        @php
                                            $hasOptionMeta = isset($item->options['sweetness']) || isset($item->options['ice_level']) || $item->addOns->isNotEmpty();
                                            $printedMeta = false;
                                        @endphp
                                        @if($hasOptionMeta)
                                            <div class="pl-5 mt-1 flex flex-wrap items-center gap-x-1.5 gap-y-0.5 text-xs text-ink-secondary">
                                                @if(isset($item->options['sweetness']))
                                                    @php
                                                        $sweetnessLabel = match($item->options['sweetness']) {
                                                            'no_sugar' => 'No Sugar',
                                                            'less_sugar', 'less' => 'Less Sugar',
                                                            'normal' => 'Normal',
                                                            default => ucwords(str_replace('_', ' ', $item->options['sweetness'])),
                                                        };
                                                        $printedMeta = true;
                                                    @endphp
                                                    <span>Gula: {{ $sweetnessLabel }}</span>
                                                @endif
                                                @if(isset($item->options['ice_level']))
                                                    @if($printedMeta)<span aria-hidden="true">·</span>@endif
                                                    @php $printedMeta = true; @endphp
                                                    <span>Es: {{ ucwords(str_replace('_', ' ', $item->options['ice_level'])) }}</span>
                                                @endif
                                                @foreach($item->addOns as $addOn)
                                                    @if($printedMeta)<span aria-hidden="true">·</span>@endif
                                                    @php $printedMeta = true; @endphp
                                                    <span class="text-coffee-700 font-medium">+ {{ $addOn->product_name }}</span>
                                                @endforeach
                                            </div>
                                        @endif

                                        @if($item->note)
                                            <div class="ml-5 mt-1.5 px-2.5 py-1 rounded-input bg-cream-100 border border-beige-200 text-xs text-coffee-950 inline-flex items-center gap-1.5">
                                                <svg class="w-3.5 h-3.5 text-coffee-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                                                </svg>
                                                <span>"{{ $item->note }}"</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="font-semibold text-ink whitespace-nowrap tabular-nums">
                                        Rp {{ number_format($item->subtotal + $item->addOns->sum('subtotal'), 0, ',', '.') }}
                                    </div>
                                </div>
                            @endforeach

                            @if($hasMoreItems)
                                @php $extraCount = $parentItems->count() - $previewLimit; @endphp
                                <button type="button"
                                        @click="expanded = !expanded"
                                        :aria-expanded="expanded.toString()"
                                        class="mt-0.5 w-full min-h-11 px-3 py-2 rounded-input bg-cream-100 border border-beige-200 hover:bg-beige-200 text-xs font-semibold text-coffee-800 transition-colors inline-flex items-center justify-center gap-1.5">
                                    <span x-text="expanded ? 'Ringkas daftar menu' : '+{{ $extraCount }} menu lainnya · Lihat semua'">+{{ $extraCount }} menu lainnya · Lihat semua</span>
                                    <svg class="w-3.5 h-3.5 transition-transform duration-150 shrink-0" :class="expanded ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>
                            @endif

                            @if($order->cancel_reason)
                                <div class="mt-1 p-2.5 rounded-input bg-cream-100 border border-danger/40 text-xs text-ink">
                                    <strong class="font-semibold text-coffee-950">Alasan Batal:</strong> {{ $order->cancel_reason }}
                                </div>
                            @endif
                        </div>

                        <div class="pt-3 border-t border-beige-200 flex flex-col gap-3">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-xs text-ink-secondary">Metode:</span>
                                    <span class="px-2.5 py-1 rounded-input bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950">
                                        {{ $order->payment_method === 'qris' ? 'QRIS' : ($order->payment_method === 'cash' ? 'Tunai / Kasir' : 'Bayar di Kasir') }}
                                    </span>

                                    @if($order->payment_proof)
                                        <button type="button"
                                                @click="showProofModal('{{ asset('storage/' . $order->payment_proof) }}', '{{ $order->order_no }}', 'Rp {{ number_format($order->total, 0, ',', '.') }}')"
                                                class="min-h-11 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-beige-200 text-coffee-950 text-xs font-semibold hover:bg-beige-300 transition-colors">
                                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                                                <circle cx="9" cy="9" r="2" />
                                                <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                            </svg>
                                            <span>Lihat Bukti Transfer</span>
                                        </button>
                                    @elseif($order->payment_method === 'qris' && $order->isMenungguVerifikasi())
                                        <span class="text-xs text-danger font-medium">Belum unggah bukti</span>
                                    @endif
                                </div>

                                <div class="text-right ml-auto">
                                    <span class="text-xs text-ink-secondary block">Total Pembayaran</span>
                                    <span class="font-heading text-xl font-bold text-coffee-950 tabular-nums">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center justify-end gap-2 pt-1">
                                @if($order->isMenungguVerifikasi())
                                    <button type="button"
                                            @click="showCancelModal('{{ route('kasir.antrean.batalkan', $order->order_no) }}', '{{ $order->order_no }}')"
                                            class="min-h-11 px-4 py-2 rounded-input bg-cream-100 border border-beige-200 text-danger hover:bg-beige-200 transition-colors text-xs font-semibold">
                                        Tolak / Batalkan
                                    </button>

                                    @php
                                        $verifyMethodLabel = $order->payment_method === 'qris'
                                            ? 'QRIS'
                                            : ($order->payment_method === 'cash' ? 'Tunai / Kasir' : 'Bayar di Kasir');
                                        $verifyTotalLabel = 'Rp ' . number_format($order->total, 0, ',', '.');
                                    @endphp
                                    <button type="button"
                                            @click="showVerifyModal('{{ route('kasir.antrean.verifikasi', $order->order_no) }}', {{ \Illuminate\Support\Js::from($order->order_no) }}, {{ \Illuminate\Support\Js::from($order->customer_name) }}, {{ \Illuminate\Support\Js::from($verifyMethodLabel) }}, {{ \Illuminate\Support\Js::from($verifyTotalLabel) }})"
                                            class="min-h-11 inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-coffee-800 text-surface hover:bg-coffee-950 transition-colors text-xs font-semibold">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <polyline points="20 6 9 17 4 12" />
                                        </svg>
                                        <span>Terima &amp; Proses (Potong Stok)</span>
                                    </button>
                                @elseif($order->isDiproses())
                                    <button type="button"
                                            @click="showCancelModal('{{ route('kasir.antrean.batalkan', $order->order_no) }}', '{{ $order->order_no }}')"
                                            class="min-h-11 px-3.5 py-2 rounded-input bg-cream-100 border border-beige-200 text-ink-secondary hover:text-danger hover:bg-beige-200 transition-colors text-xs font-medium">
                                        Batalkan Pesanan
                                    </button>

                                    <a href="{{ route('kasir.struk', $order->order_no) }}" target="_blank" class="min-h-11 inline-flex items-center gap-1.5 px-4 py-2 rounded-input bg-cream-100 border border-beige-200 text-coffee-950 hover:bg-beige-200 transition-colors text-xs font-semibold">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <polyline points="6 9 6 2 18 2 18 9" />
                                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                                            <rect width="12" height="8" x="6" y="14" />
                                        </svg>
                                        <span>Cetak Struk</span>
                                    </a>

                                    <form action="{{ route('kasir.antrean.selesai', $order->order_no) }}"
                                          method="POST"
                                          x-data="{ submitting: false }"
                                          @submit="submitting = true">
                                        @csrf
                                        <button type="submit" :disabled="submitting" class="min-h-11 inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-success text-surface hover:opacity-90 disabled:opacity-60 transition-opacity text-xs font-semibold">
                                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M18 6 7 17l-5-5" />
                                                <path d="m22 10-7.5 7.5L13 16" />
                                            </svg>
                                            <span x-show="!submitting">Tandai Selesai</span>
                                            <span x-cloak x-show="submitting">Menyimpan...</span>
                                        </button>
                                    </form>
                                @elseif($order->isSelesai())
                                    <a href="{{ route('kasir.struk', $order->order_no) }}" target="_blank" class="min-h-11 inline-flex items-center gap-1.5 px-4 py-2 rounded-input bg-cream-100 border border-beige-200 text-coffee-950 hover:bg-beige-200 transition-colors text-xs font-semibold">
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <polyline points="6 9 6 2 18 2 18 9" />
                                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                                            <rect width="12" height="8" x="6" y="14" />
                                        </svg>
                                        <span>Cetak Ulang Struk</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        @endif
        </div>

        <div x-cloak
             x-show="previewModal"
             role="dialog"
             aria-modal="true"
             aria-labelledby="proof-modal-title"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            <div class="bg-surface rounded-modal max-w-lg w-[92%] sm:w-full max-h-[90vh] overflow-y-auto p-6 shadow-modal border border-beige-200 flex flex-col gap-4" @click.away="previewModal = false">
                <div class="flex items-start justify-between gap-3 border-b border-beige-200 pb-3">
                    <div>
                        <h2 id="proof-modal-title" class="font-heading text-lg font-semibold text-coffee-950">Bukti Transfer QRIS</h2>
                        <p class="text-xs text-ink-secondary mt-0.5 tabular-nums">Pesanan <span class="font-semibold text-ink" x-text="previewOrderNo"></span> · Tagihan <span class="font-semibold text-coffee-800" x-text="previewTotal"></span></p>
                    </div>
                    <button type="button"
                            @click="previewModal = false"
                            aria-label="Tutup pratinjau bukti transfer"
                            class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full text-ink-secondary hover:bg-cream-100 hover:text-ink transition-colors shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>

                <div class="rounded-card overflow-hidden bg-cream-100 border border-beige-200 max-h-[60vh] flex items-center justify-center p-2">
                    <img :src="previewImg" alt="Bukti transfer pembayaran QRIS" decoding="async" class="max-h-[56vh] w-auto object-contain">
                </div>

                <div class="flex justify-end pt-1">
                    <button type="button" @click="previewModal = false" class="min-h-11 px-5 py-2.5 rounded-full bg-cream-100 border border-beige-200 text-coffee-950 font-semibold text-xs hover:bg-beige-200 transition-colors">
                        Tutup
                    </button>
                </div>
            </div>
        </div>

        <div x-cloak
             x-show="cancelModal"
             role="dialog"
             aria-modal="true"
             aria-labelledby="cancel-modal-title"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            <div class="bg-surface rounded-modal max-w-md w-[92%] sm:w-full max-h-[90vh] overflow-y-auto p-6 shadow-modal border border-beige-200 flex flex-col gap-4" @click.away="cancelModal = false">
                <div class="flex items-center justify-between gap-3 border-b border-beige-200 pb-3">
                    <div class="flex items-center gap-2 text-danger">
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                            <path d="M12 9v4" />
                            <path d="M12 17h.01" />
                        </svg>
                        <h2 id="cancel-modal-title" class="font-heading text-lg font-semibold">Batalkan Pesanan</h2>
                    </div>
                    <button type="button"
                            @click="cancelModal = false"
                            aria-label="Tutup modal pembatalan"
                            class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full text-ink-secondary hover:bg-cream-100 hover:text-ink transition-colors shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>

                <form :action="cancelActionUrl" method="POST" x-data="{ submitting: false }" @submit="submitting = true" class="flex flex-col gap-4">
                    @csrf
                    <p class="text-xs text-ink-secondary leading-relaxed">
                        Apakah Anda yakin ingin membatalkan pesanan <span class="font-semibold text-ink tabular-nums" x-text="cancelOrderNo"></span>? Jika pesanan sudah sempat diproses, stok bahan yang dipotong akan dikembalikan otomatis.
                    </p>

                    <div>
                        <label for="cancel_reason" class="block text-xs font-medium text-ink mb-1.5">Alasan Pembatalan (Wajib)</label>
                        <textarea id="cancel_reason" name="cancel_reason" required rows="3"
                                  placeholder="Contoh: Bukti transfer tidak valid, stok bahan habis mendadak, atau pelanggan membatalkan..."
                                  class="w-full p-3 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:ring-2 focus:ring-coffee-800 focus:outline-none"></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-beige-200">
                        <button type="button" @click="cancelModal = false" class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-coffee-950 text-xs font-semibold hover:bg-beige-200 transition-colors">
                            Batal
                        </button>
                        <button type="submit" :disabled="submitting" class="min-h-11 px-5 py-2.5 rounded-full bg-danger text-surface text-xs font-semibold hover:opacity-90 disabled:opacity-60 transition-opacity">
                            <span x-show="!submitting">Konfirmasi Batalkan</span>
                            <span x-cloak x-show="submitting">Membatalkan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div x-cloak
             x-show="verifyModal"
             role="dialog"
             aria-modal="true"
             aria-labelledby="verify-modal-title"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            <div class="bg-surface rounded-modal max-w-md w-[92%] sm:w-full max-h-[90vh] overflow-y-auto p-6 shadow-modal border border-beige-200 flex flex-col gap-4" @click.away="verifyModal = false">
                <div class="flex items-center justify-between gap-3 border-b border-beige-200 pb-3">
                    <div class="flex items-center gap-2 text-coffee-800">
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                        <h2 id="verify-modal-title" class="font-heading text-lg font-semibold text-coffee-950">Verifikasi Pembayaran</h2>
                    </div>
                    <button type="button"
                            @click="verifyModal = false"
                            aria-label="Tutup modal verifikasi pembayaran"
                            class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full text-ink-secondary hover:bg-cream-100 hover:text-ink transition-colors shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>

                <div class="flex flex-col gap-3">
                    <p class="text-xs text-ink-secondary leading-relaxed">
                        Pastikan dana telah diterima. Pesanan akan langsung diteruskan ke antrean barista dan stok bahan baku dipotong otomatis.
                    </p>

                    <div class="p-3.5 rounded-input bg-cream-100 border border-beige-200 flex flex-col gap-2 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-ink-secondary">No. Pesanan</span>
                            <span class="font-semibold text-coffee-950 tabular-nums" x-text="verifyOrderNo"></span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-ink-secondary">Pemesan</span>
                            <span class="font-medium text-ink" x-text="verifyCustomerName"></span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-ink-secondary">Metode</span>
                            <span class="font-medium text-ink" x-text="verifyMethod"></span>
                        </div>
                        <div class="flex items-center justify-between gap-2 pt-2 border-t border-beige-200">
                            <span class="text-ink-secondary font-medium">Total Pembayaran</span>
                            <span class="font-heading text-sm font-bold text-coffee-950 tabular-nums" x-text="verifyTotal"></span>
                        </div>
                    </div>
                </div>

                <form :action="verifyActionUrl" method="POST" x-data="{ submitting: false }" @submit="submitting = true" class="flex items-center justify-end gap-2 pt-2 border-t border-beige-200">
                    @csrf
                    <button type="button" @click="verifyModal = false" class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-coffee-950 text-xs font-semibold hover:bg-beige-200 transition-colors">
                        Batal
                    </button>
                    <button type="submit" :disabled="submitting" class="min-h-11 inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 disabled:opacity-60 transition-colors">
                        <span x-show="!submitting">Ya, Verifikasi &amp; Proses</span>
                        <span x-cloak x-show="submitting">Memproses...</span>
                    </button>
                </form>
            </div>
        </div>

    </div>
</x-kasir-layout>
