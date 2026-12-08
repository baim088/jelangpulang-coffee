<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Periodik Stok - {{ $store['name'] }}</title>
    @include('admin.exports.pdf-styles')
</head>
<body>
    <header class="doc-header">
        <div class="doc-store-name">{{ $store['name'] }}</div>
        <h1 class="doc-header-title">Rekap Periodik Stok ({{ $periodInfo['label'] }})</h1>
        <div class="doc-meta">
            {{ $store['address'] }}@if($store['phone']) &middot; Telp: {{ $store['phone'] }}@endif
            <br>
            Filter Tipe: {{ strtoupper($type) }} &middot; Rumus: Stok Akhir = Stok Awal + Masuk &minus; Keluar &middot; Dicetak oleh {{ $printedBy }} pada {{ $printedAt }}
        </div>
    </header>

    <section>
        <h2 class="section-title">Rekap Mutasi Stok ({{ $rows->count() }} Item)</h2>
        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width: 30px;">No</th>
                    <th>Nama Item Stok</th>
                    <th style="width: 68px;">Tipe</th>
                    <th style="width: 45px;">Satuan</th>
                    <th class="text-right" style="width: 66px;">Stok Awal</th>
                    <th class="text-right" style="width: 66px;">Masuk (IN)</th>
                    <th class="text-right" style="width: 66px;">Keluar (OUT)</th>
                    <th class="text-right" style="width: 68px;">Stok Akhir</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $idx => $row)
                    @php
                        $dec = $row->unit === 'pcs' ? 0 : 1;
                        $typeLabel = match ($row->type) {
                            'bahan' => 'Bahan Baku',
                            'kemasan' => 'Kemasan',
                            'jadi' => 'Produk Jadi',
                            default => ucfirst($row->type),
                        };
                    @endphp
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td>{{ $row->name }}</td>
                        <td>{{ $typeLabel }}</td>
                        <td>{{ $row->unit }}</td>
                        <td class="text-right">{{ number_format($row->opening_stock, $dec, ',', '.') }}</td>
                        <td class="text-right">+{{ number_format($row->total_in, $dec, ',', '.') }}</td>
                        <td class="text-right">-{{ number_format($row->total_out, $dec, ',', '.') }}</td>
                        <td class="text-right"><strong>{{ number_format($row->closing_stock, $dec, ',', '.') }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center muted">Tidak ada data stok untuk filter saat ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <footer class="doc-footer">
        Dokumen resmi rekap periodik stok {{ $store['name'] }} &middot; Dihasilkan otomatis oleh sistem pada {{ $printedAt }}.
    </footer>
</body>
</html>
