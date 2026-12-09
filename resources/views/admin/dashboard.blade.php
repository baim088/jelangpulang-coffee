<x-admin-layout>
    <x-slot:title>Dashboard Admin - JelangPulang</x-slot:title>

    <div class="flex flex-col gap-6">
        <div>
            <h1 class="font-heading text-2xl sm:text-3xl font-bold text-coffee-950 tracking-tight">Dashboard Admin</h1>
            <p class="text-sm text-ink-secondary mt-1">
                Ringkasan operasional, performa penjualan, dan peringatan stok minimum kedai.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-4 xl:p-5 rounded-card bg-surface border border-beige-200 shadow-card flex flex-col justify-between">
                <span class="text-xs font-medium text-ink-secondary">Omzet Hari Ini</span>
                <div class="mt-3">
                    <span class="font-heading text-xl xl:text-2xl font-bold text-coffee-950 block whitespace-nowrap tabular-nums">
                        Rp {{ number_format($todayRevenue, 0, ',', '.') }}
                    </span>
                    <p class="text-xs text-ink-secondary mt-1 tabular-nums">{{ $todayTransactions }} transaksi terbayar</p>
                </div>
            </div>

            <div class="p-4 xl:p-5 rounded-card bg-surface border border-beige-200 shadow-card flex flex-col justify-between">
                <span class="text-xs font-medium text-ink-secondary">Tunai vs QRIS Hari Ini</span>
                <div class="mt-3 space-y-1 text-xs tabular-nums">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-ink-secondary">Tunai</span>
                        <span class="font-semibold text-coffee-800 whitespace-nowrap">Rp {{ number_format($todayCash, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-ink-secondary">QRIS</span>
                        <span class="font-semibold text-info whitespace-nowrap">Rp {{ number_format($todayQris, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <div class="p-4 xl:p-5 rounded-card bg-surface border border-beige-200 shadow-card flex flex-col justify-between">
                <span class="text-xs font-medium text-ink-secondary">Pesanan Aktif</span>
                <div class="mt-3">
                    <span class="font-heading text-xl xl:text-2xl font-bold text-coffee-800 block whitespace-nowrap tabular-nums">
                        {{ $activeOrdersCount }} Pesanan
                    </span>
                    <p class="text-xs text-ink-secondary mt-1">Menunggu verifikasi &amp; diracik</p>
                </div>
            </div>

            <div class="p-4 xl:p-5 rounded-card bg-surface border border-beige-200 shadow-card flex flex-col justify-between">
                <span class="text-xs font-medium text-ink-secondary">Low Stock Alert</span>
                <div class="mt-3">
                    <span class="font-heading text-xl xl:text-2xl font-bold block whitespace-nowrap tabular-nums {{ $lowStockItems->total() > 0 ? 'text-danger' : 'text-success' }}">
                        {{ $lowStockItems->total() }} Item
                    </span>
                    <p class="text-xs text-ink-secondary mt-1">
                        {{ $lowStockItems->total() > 0 ? 'Di bawah atau setara minimum' : 'Seluruh stok aman' }}
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <section aria-labelledby="revenue-trend-heading" class="lg:col-span-7 bg-surface rounded-card border border-beige-200 shadow-card p-5 sm:p-6">
                <div class="mb-5">
                    <h2 id="revenue-trend-heading" class="font-heading text-lg font-semibold text-coffee-950">Grafik Omzet 7 Hari Terakhir</h2>
                    <p class="text-xs text-ink-secondary mt-0.5">Akumulasi pesanan berstatus diproses dan selesai per hari.</p>
                </div>

                <div class="overflow-x-auto">
                    <div class="min-w-[420px] sm:min-w-0">
                        <div class="grid grid-cols-7 gap-2 sm:gap-3 items-end h-52 pt-4 border-b border-beige-200 pb-3">
                            @foreach($dailyTrend as $day)
                                @php
                                    $heightPercent = $day['revenue'] > 0
                                        ? max(10, (int) round(($day['revenue'] / $maxTrendRevenue) * 100))
                                        : 4;
                                @endphp
                                <div class="flex flex-col items-center justify-end h-full gap-1.5 min-w-0">
                                    <span class="text-[10px] font-medium text-ink-secondary tabular-nums truncate max-w-full">
                                        {{ $day['revenue'] > 0 ? number_format($day['revenue'] / 1000, 0) . 'rb' : '0' }}
                                    </span>
                                    <div class="w-full max-w-10 rounded-t-md transition-all {{ $day['revenue'] > 0 ? 'bg-coffee-800' : 'bg-beige-200' }}"
                                         style="height: {{ $heightPercent }}%;"
                                         title="{{ $day['date_label'] }}: Rp {{ number_format($day['revenue'], 0, ',', '.') }} ({{ $day['count'] }} transaksi)"></div>
                                </div>
                            @endforeach
                        </div>

                        <div class="grid grid-cols-7 gap-2 sm:gap-3 pt-2.5 text-center">
                            @foreach($dailyTrend as $day)
                                <div>
                                    <span class="block text-xs font-semibold text-coffee-950">{{ $day['label'] }}</span>
                                    <span class="block text-[11px] text-ink-secondary tabular-nums">{{ $day['date_label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            <section aria-labelledby="top-products-heading" class="lg:col-span-5 bg-surface rounded-card border border-beige-200 shadow-card p-5 sm:p-6 space-y-4">
                <div>
                    <h2 id="top-products-heading" class="font-heading text-lg font-semibold text-coffee-950">5 Menu Terlaris Bulan Ini</h2>
                    <p class="text-xs text-ink-secondary mt-0.5">Berdasarkan kuantitas porsi terjual bulan berjalan.</p>
                </div>

                @if($topProducts->isEmpty())
                    <p class="py-10 text-center text-xs text-ink-secondary">Belum ada penjualan terverifikasi pada bulan ini.</p>
                @else
                    <ol class="divide-y divide-beige-200">
                        @foreach($topProducts as $idx => $item)
                            <li class="py-3 flex items-center justify-between gap-3 text-xs">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-6 h-6 rounded-full bg-cream-100 border border-beige-200 text-coffee-950 font-semibold inline-flex items-center justify-center shrink-0 tabular-nums">
                                        {{ $idx + 1 }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="font-semibold text-ink truncate">{{ $item->product_name }}</p>
                                        <p class="text-ink-secondary tabular-nums">{{ (int) $item->total_qty }} porsi</p>
                                    </div>
                                </div>
                                <span class="font-semibold text-coffee-800 whitespace-nowrap tabular-nums">
                                    Rp {{ number_format($item->total_revenue, 0, ',', '.') }}
                                </span>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </section>
        </div>

        <section aria-labelledby="low-stock-heading" class="bg-surface rounded-card border border-beige-200 shadow-card overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-beige-200 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 id="low-stock-heading" class="font-heading text-lg font-semibold text-coffee-950">Peringatan Stok Minimum (Low Stock Alert)</h2>
                    <p class="text-xs text-ink-secondary mt-0.5">Item bahan baku, kemasan, atau produk jadi dengan stok di bawah atau setara batas minimum.</p>
                </div>
            </div>

            @if($lowStockItems->isEmpty())
                <div class="p-5 sm:p-6">
                    <div class="p-4 rounded-input bg-cream-100 border border-beige-200 text-xs text-success font-medium">
                        Semua stok bahan baku, kemasan, dan produk jadi saat ini berada di atas batas minimum.
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-beige-200 bg-cream-100 text-ink-secondary font-semibold">
                            <tr>
                                <th class="pl-5 sm:pl-6 pr-3.5 py-3.5 whitespace-nowrap">Nama Item</th>
                                <th class="px-3.5 py-3.5 whitespace-nowrap">Tipe</th>
                                <th class="px-3.5 py-3.5 text-right whitespace-nowrap">Stok Saat Ini</th>
                                <th class="px-3.5 py-3.5 text-right whitespace-nowrap">Stok Minimum</th>
                                <th class="pl-3.5 pr-5 sm:pr-6 py-3.5 text-center whitespace-nowrap">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-beige-200">
                            @foreach($lowStockItems as $stock)
                                <tr class="hover:bg-cream-100/60">
                                    <td class="pl-5 sm:pl-6 pr-3.5 py-3.5 font-semibold text-ink whitespace-nowrap">{{ $stock->name }}</td>
                                    <td class="px-3.5 py-3.5 capitalize text-ink-secondary whitespace-nowrap">{{ $stock->type }}</td>
                                    <td class="px-3.5 py-3.5 text-right font-semibold tabular-nums text-danger whitespace-nowrap">
                                        {{ number_format($stock->current_stock, 0, ',', '.') }} {{ $stock->unit }}
                                    </td>
                                    <td class="px-3.5 py-3.5 text-right tabular-nums text-ink-secondary whitespace-nowrap">
                                        {{ number_format($stock->min_stock, 0, ',', '.') }} {{ $stock->unit }}
                                    </td>
                                    <td class="pl-3.5 pr-5 sm:pr-6 py-3.5 text-center whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $stock->current_stock <= 0 ? 'bg-danger text-surface' : 'bg-warning text-ink' }}">
                                            {{ $stock->current_stock <= 0 ? 'Habis' : 'Menipis' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $lowStockItems->links('vendor.pagination.admin') }}
            @endif
        </section>
    </div>
</x-admin-layout>
