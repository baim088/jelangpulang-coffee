<x-admin-layout>
    <x-slot:title>Laporan Penjualan - Admin JelangPulang</x-slot:title>

    @php
        $exportParams = [
            'period' => $periodInfo['period'],
            'date_from' => $periodInfo['from_input'],
            'date_to' => $periodInfo['to_input'],
            'method' => $method,
            'channel' => $channel,
        ];
    @endphp

    <div class="flex flex-col gap-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <h1 class="font-heading text-2xl sm:text-3xl font-bold text-coffee-950 tracking-tight">Laporan Penjualan</h1>
                <p class="text-sm text-ink-secondary mt-1">
                    Menampilkan periode <strong class="text-coffee-950">{{ $periodInfo['label'] }}</strong> &middot; hanya transaksi berstatus diproses &amp; selesai.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('admin.reports.sales.export', array_merge(['format' => 'pdf'], $exportParams)) }}"
                   class="min-h-11 px-4 py-2 rounded-full bg-coffee-800 text-surface hover:bg-coffee-950 transition-colors inline-flex items-center gap-2 text-xs font-semibold">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <polyline points="14 2 14 8 20 8" />
                        <path d="M12 18v-6" />
                        <path d="m9 15 3 3 3-3" />
                    </svg>
                    <span>Unduh PDF</span>
                </a>

                <a href="{{ route('admin.reports.sales.export', array_merge(['format' => 'excel'], $exportParams)) }}"
                   class="min-h-11 px-4 py-2 rounded-full bg-surface border border-beige-200 text-coffee-950 hover:bg-beige-200 transition-colors inline-flex items-center gap-2 text-xs font-semibold">
                    <svg class="w-4 h-4 shrink-0 text-success" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="18" height="18" x="3" y="3" rx="2" />
                        <path d="M3 9h18" />
                        <path d="M9 21V9" />
                    </svg>
                    <span>Unduh Excel (.xlsx)</span>
                </a>
            </div>
        </div>

        <div class="bg-surface rounded-card border border-beige-200 shadow-card p-4 sm:p-5 flex flex-col gap-3.5"
             x-data="{ period: @js($periodInfo['period']) }">
            <div class="flex flex-wrap items-center gap-2">
                @foreach([
                    'daily' => 'Harian',
                    'weekly' => 'Mingguan (7 Hari)',
                    'monthly' => 'Bulan Ini',
                    'custom' => 'Rentang Kustom',
                ] as $key => $label)
                    <a href="{{ route('admin.reports.sales', ['period' => $key, 'method' => $method, 'channel' => $channel]) }}"
                       class="min-h-11 inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold transition-colors {{ $periodInfo['period'] === $key ? 'bg-coffee-800 text-surface' : 'bg-cream-100 text-ink-secondary hover:bg-beige-200 hover:text-coffee-950' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form action="{{ route('admin.reports.sales') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 pt-3.5 border-t border-beige-200 items-end">
                <input type="hidden" name="period" value="custom">

                <div class="sm:col-span-3">
                    <label for="sales-date-from" class="block text-xs font-semibold text-coffee-950 mb-1">Dari Tanggal</label>
                    <input id="sales-date-from" type="date" name="date_from" value="{{ $periodInfo['from_input'] }}"
                           class="w-full min-h-11 px-3 py-2.5 rounded-input bg-surface text-xs text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                </div>

                <div class="sm:col-span-3">
                    <label for="sales-date-to" class="block text-xs font-semibold text-coffee-950 mb-1">Sampai Tanggal</label>
                    <input id="sales-date-to" type="date" name="date_to" value="{{ $periodInfo['to_input'] }}"
                           class="w-full min-h-11 px-3 py-2.5 rounded-input bg-surface text-xs text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                </div>

                <div class="sm:col-span-2">
                    <label for="sales-method" class="block text-xs font-semibold text-coffee-950 mb-1">Metode Bayar</label>
                    <select id="sales-method" name="method"
                            class="w-full min-h-11 px-3 py-2.5 rounded-input bg-surface text-xs text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        <option value="all" {{ $method === 'all' ? 'selected' : '' }}>Semua</option>
                        <option value="qris" {{ $method === 'qris' ? 'selected' : '' }}>QRIS</option>
                        <option value="cash" {{ $method === 'cash' ? 'selected' : '' }}>Tunai POS</option>
                        <option value="pay_at_counter" {{ $method === 'pay_at_counter' ? 'selected' : '' }}>Bayar di Kasir</option>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="sales-channel" class="block text-xs font-semibold text-coffee-950 mb-1">Kanal</label>
                    <select id="sales-channel" name="channel"
                            class="w-full min-h-11 px-3 py-2.5 rounded-input bg-surface text-xs text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        <option value="all" {{ $channel === 'all' ? 'selected' : '' }}>Semua</option>
                        <option value="self_order" {{ $channel === 'self_order' ? 'selected' : '' }}>Self-Order</option>
                        <option value="walk_in" {{ $channel === 'walk_in' ? 'selected' : '' }}>POS Walk-in</option>
                    </select>
                </div>

                <div class="sm:col-span-2 flex items-center gap-2">
                    <button type="submit" class="w-full min-h-11 px-4 py-2.5 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 transition-colors">
                        Terapkan
                    </button>
                </div>
            </form>
        </div>

        {{-- Kartu Ringkasan Pemasukan & Kanal (FR-D15, FR-D20) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-4 xl:p-5 rounded-card bg-surface border border-beige-200 shadow-card flex flex-col justify-between">
                <span class="text-xs font-medium text-ink-secondary">Omzet Kotor Periode</span>
                <div class="mt-3">
                    <span class="font-heading text-xl xl:text-2xl font-bold text-coffee-950 block whitespace-nowrap tabular-nums">
                        Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}
                    </span>
                    <p class="text-xs text-ink-secondary mt-1 tabular-nums">{{ $summary['total_orders'] }} transaksi &middot; rata-rata Rp {{ number_format($summary['avg_order'], 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="p-4 xl:p-5 rounded-card bg-surface border border-beige-200 shadow-card flex flex-col justify-between">
                <span class="text-xs font-medium text-ink-secondary">Tunai vs QRIS</span>
                <div class="mt-3 space-y-1 text-xs tabular-nums">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-ink-secondary">Tunai</span>
                        <span class="font-semibold text-coffee-800 whitespace-nowrap">Rp {{ number_format($summary['cash_total'], 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-ink-secondary">QRIS</span>
                        <span class="font-semibold text-info whitespace-nowrap">Rp {{ number_format($summary['qris_total'], 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <div class="p-4 xl:p-5 rounded-card bg-surface border border-beige-200 shadow-card flex flex-col justify-between">
                <span class="text-xs font-medium text-ink-secondary">Self-Order vs Walk-in</span>
                <div class="mt-3 space-y-1 text-xs tabular-nums">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-ink-secondary">Self-Order ({{ $summary['self_order_count'] }})</span>
                        <span class="font-semibold text-coffee-950 whitespace-nowrap">Rp {{ number_format($summary['self_order_revenue'], 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-ink-secondary">Walk-in ({{ $summary['walk_in_count'] }})</span>
                        <span class="font-semibold text-coffee-950 whitespace-nowrap">Rp {{ number_format($summary['walk_in_revenue'], 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <div class="p-4 xl:p-5 rounded-card bg-surface border border-beige-200 shadow-card flex flex-col justify-between">
                <span class="text-xs font-medium text-ink-secondary">Omzet Bersih (Setelah Refund)</span>
                <div class="mt-3">
                    <span class="font-heading text-xl xl:text-2xl font-bold text-success block whitespace-nowrap tabular-nums">
                        Rp {{ number_format($summary['net_revenue'], 0, ',', '.') }}
                    </span>
                    <p class="text-xs text-ink-secondary mt-1 tabular-nums">
                        Refund: Rp {{ number_format($summary['refund_total'], 0, ',', '.') }} ({{ $summary['refund_count'] }}x)
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Produk Terlaris (FR-D16) --}}
            <section class="lg:col-span-4 bg-surface rounded-card border border-beige-200 shadow-card overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-beige-200">
                    <h2 class="text-sm font-semibold text-coffee-950">Produk Terlaris Periode Ini</h2>
                </div>
                @if($topProducts->isEmpty())
                    <div class="p-6 text-center text-xs text-ink-secondary">Belum ada produk terjual pada periode ini.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="border-b border-beige-200 bg-cream-100 text-ink-secondary font-semibold">
                                <tr>
                                    <th class="pl-5 sm:pl-6 pr-3 py-3">Menu</th>
                                    <th class="px-3 py-3 text-right">Qty</th>
                                    <th class="pl-3 pr-5 sm:pr-6 py-3 text-right">Omzet</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-beige-200">
                                @foreach($topProducts as $item)
                                    <tr>
                                        <td class="pl-5 sm:pl-6 pr-3 py-3 font-medium text-ink">{{ $item->product_name }}</td>
                                        <td class="px-3 py-3 text-right tabular-nums text-ink-secondary">{{ (int) $item->total_qty }}</td>
                                        <td class="pl-3 pr-5 sm:pr-6 py-3 text-right tabular-nums font-semibold text-coffee-950 whitespace-nowrap">
                                            Rp {{ number_format((int) $item->total_revenue, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            {{-- Detail Transaksi (FR-D16) --}}
            <section class="lg:col-span-8 bg-surface rounded-card border border-beige-200 shadow-card overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-beige-200 flex items-center justify-between gap-2">
                    <h2 class="text-sm font-semibold text-coffee-950">Detail Transaksi Penjualan</h2>
                    <span class="px-2 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-[11px] font-medium text-ink-secondary tabular-nums">
                        {{ $orders->total() }} transaksi
                    </span>
                </div>

                @if($orders->isEmpty())
                    <div class="p-10 text-center text-xs text-ink-secondary">
                        Belum ada transaksi berstatus diproses atau selesai pada periode ini.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="border-b border-beige-200 bg-cream-100 text-ink-secondary font-semibold">
                                <tr>
                                    <th class="pl-5 sm:pl-6 pr-3.5 py-3.5 whitespace-nowrap">No. Pesanan</th>
                                    <th class="px-3.5 py-3.5 whitespace-nowrap">Pelanggan &amp; Kanal</th>
                                    <th class="px-3.5 py-3.5 whitespace-nowrap">Metode</th>
                                    <th class="px-3.5 py-3.5">Rincian Item</th>
                                    <th class="pl-3.5 pr-5 sm:pr-6 py-3.5 text-right whitespace-nowrap">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-beige-200">
                                @foreach($orders as $order)
                                    @php
                                        $itemSummary = $order->items->map(fn ($it) => "{$it->qty}x {$it->product_name}")->implode(', ');
                                    @endphp
                                    <tr class="hover:bg-cream-100/60">
                                        <td class="pl-5 sm:pl-6 pr-3.5 py-3.5 whitespace-nowrap">
                                            <span class="font-semibold text-coffee-950 tabular-nums block">{{ $order->order_no }}</span>
                                            <span class="text-[11px] text-ink-secondary tabular-nums">{{ $order->created_at?->format('d/m/Y H:i') }}</span>
                                        </td>
                                        <td class="px-3.5 py-3.5 whitespace-nowrap">
                                            <span class="font-semibold text-ink block">{{ $order->customer_name }}</span>
                                            <span class="text-[11px] text-ink-secondary">{{ $order->channel === 'walk_in' ? 'Walk-in' : 'Self-Order' }}</span>
                                        </td>
                                        <td class="px-3.5 py-3.5 uppercase text-ink-secondary whitespace-nowrap">
                                            {{ $order->payment_method === 'pay_at_counter' ? 'Kasir' : $order->payment_method }}
                                        </td>
                                        <td class="px-3.5 py-3.5 text-ink-secondary max-w-xs truncate" title="{{ $itemSummary }}">
                                            {{ $itemSummary ?: '-' }}
                                        </td>
                                        <td class="pl-3.5 pr-5 sm:pr-6 py-3.5 text-right font-semibold text-coffee-950 tabular-nums whitespace-nowrap">
                                            Rp {{ number_format($order->total, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{ $orders->links('vendor.pagination.admin') }}
                @endif
            </section>
        </div>
    </div>
</x-admin-layout>
