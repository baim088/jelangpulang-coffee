<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan - {{ $store['name'] }}</title>
    @include('admin.exports.pdf-styles')
</head>
<body>
    <header class="doc-header">
        <div class="doc-store-name">{{ $store['name'] }}</div>
        <h1 class="doc-header-title">Laporan Penjualan ({{ $periodInfo['label'] }})</h1>
        <div class="doc-meta">
            {{ $store['address'] }}@if($store['phone']) &middot; Telp: {{ $store['phone'] }}@endif
            <br>
            Filter: Metode {{ strtoupper($method) }} &middot; Kanal {{ strtoupper($channel) }} &middot; Dicetak oleh {{ $printedBy }} pada {{ $printedAt }}
        </div>
    </header>

    <section class="avoid-break">
        <h2 class="section-title">1. Ringkasan Pemasukan &amp; Refund</h2>
        <table>
            <thead>
                <tr>
                    <th>Komponen Penjualan</th>
                    <th class="text-center">Jumlah</th>
                    <th class="text-right">Nominal (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="summary-label">Total Omzet Penjualan Kotor (Diproses &amp; Selesai)</td>
                    <td class="text-center">{{ $summary['total_orders'] }} transaksi</td>
                    <td class="text-right">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Rata-Rata Nilai Transaksi</td>
                    <td class="text-center">-</td>
                    <td class="text-right">Rp {{ number_format($summary['avg_order'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Pembayaran Tunai (POS Walk-in + Bayar di Kasir)</td>
                    <td class="text-center">-</td>
                    <td class="text-right">Rp {{ number_format($summary['cash_total'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Pembayaran QRIS</td>
                    <td class="text-center">-</td>
                    <td class="text-right">Rp {{ number_format($summary['qris_total'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Kanal Self-Order Pelanggan</td>
                    <td class="text-center">{{ $summary['self_order_count'] }} transaksi</td>
                    <td class="text-right">Rp {{ number_format($summary['self_order_revenue'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Kanal POS Walk-in Kasir</td>
                    <td class="text-center">{{ $summary['walk_in_count'] }} transaksi</td>
                    <td class="text-right">Rp {{ number_format($summary['walk_in_revenue'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Total Refund Disetujui / Selesai</td>
                    <td class="text-center">{{ $summary['refund_count'] }} refund</td>
                    <td class="text-right">- Rp {{ number_format($summary['refund_total'], 0, ',', '.') }}</td>
                </tr>
                <tr class="total-row">
                    <td>Estimasi Omzet Bersih Setelah Refund</td>
                    <td class="text-center">-</td>
                    <td class="text-right">Rp {{ number_format($summary['net_revenue'], 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
    </section>

    <section class="avoid-break">
        <h2 class="section-title">2. Daftar Produk Terlaris</h2>
        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width: 34px;">No</th>
                    <th>Nama Produk</th>
                    <th class="text-right" style="width: 85px;">Qty Terjual</th>
                    <th class="text-right" style="width: 120px;">Omzet (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topProducts as $idx => $item)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td>{{ $item->product_name }}</td>
                        <td class="text-right">{{ number_format((int) $item->total_qty, 0, ',', '.') }} porsi</td>
                        <td class="text-right">Rp {{ number_format((int) $item->total_revenue, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center muted">Tidak ada penjualan produk pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <section>
        <h2 class="section-title">3. Detail Transaksi ({{ $orders->count() }} Pesanan)</h2>
        <table>
            <thead>
                <tr>
                    <th style="width: 88px;">No. Pesanan</th>
                    <th style="width: 78px;">Waktu</th>
                    <th style="width: 92px;">Pelanggan</th>
                    <th style="width: 70px;">Kanal / Bayar</th>
                    <th>Rincian Item</th>
                    <th class="text-right" style="width: 82px;">Total (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    @php
                        $itemText = $order->items->map(function ($it) {
                            $addons = $it->addOns->pluck('product_name')->implode(', ');
                            $var = $it->variant && $it->variant !== 'all' ? ' (' . strtoupper($it->variant) . ')' : '';

                            return "{$it->qty}x {$it->product_name}{$var}" . ($addons !== '' ? " [+ {$addons}]" : '');
                        })->implode(', ');
                    @endphp
                    <tr>
                        <td>
                            <strong>{{ $order->order_no }}</strong>
                            <div class="muted">{{ ucfirst($order->status) }}</div>
                        </td>
                        <td>{{ $order->created_at?->format('d/m/Y H:i') }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td>
                            {{ $order->channel === 'walk_in' ? 'Walk-in' : 'Self-Order' }}
                            <div class="muted">{{ strtoupper($order->payment_method) }}</div>
                        </td>
                        <td>{{ $itemText ?: '-' }}</td>
                        <td class="text-right">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center muted">Tidak ada transaksi berstatus diproses atau selesai pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <footer class="doc-footer">
        Dokumen resmi laporan penjualan {{ $store['name'] }} &middot; Dihasilkan otomatis oleh sistem pada {{ $printedAt }}.
    </footer>
</body>
</html>
