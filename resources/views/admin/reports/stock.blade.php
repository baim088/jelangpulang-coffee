<x-admin-layout>
    <x-slot:title>Laporan Stok Periodik - Admin JelangPulang</x-slot:title>

    @php
        $exportParams = [
            'period' => $periodInfo['period'],
            'date_from' => $periodInfo['from_input'],
            'date_to' => $periodInfo['to_input'],
            'type' => $type,
        ];
    @endphp

    <div class="flex flex-col gap-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <h1 class="font-heading text-2xl sm:text-3xl font-bold text-coffee-950 tracking-tight">Laporan Rekap Stok Periodik</h1>
                <p class="text-sm text-ink-secondary mt-1">
                    Periode <strong class="text-coffee-950">{{ $periodInfo['label'] }}</strong> &middot; Stok Akhir = Stok Awal + Masuk &minus; Keluar.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('admin.reports.stock.export', array_merge(['format' => 'pdf'], $exportParams)) }}"
                   class="min-h-11 px-4 py-2 rounded-full bg-coffee-800 text-surface hover:bg-coffee-950 transition-colors inline-flex items-center gap-2 text-xs font-semibold">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <polyline points="14 2 14 8 20 8" />
                        <path d="M12 18v-6" />
                        <path d="m9 15 3 3 3-3" />
                    </svg>
                    <span>Unduh PDF</span>
                </a>

                <a href="{{ route('admin.reports.stock.export', array_merge(['format' => 'excel'], $exportParams)) }}"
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

        <div class="bg-surface rounded-card border border-beige-200 shadow-card p-4 sm:p-5 flex flex-col gap-3.5">
            <div class="flex flex-wrap items-center gap-2">
                @foreach([
                    'daily' => 'Harian',
                    'weekly' => 'Mingguan (7 Hari)',
                    'monthly' => 'Bulan Ini',
                    'custom' => 'Rentang Kustom',
                ] as $key => $label)
                    <a href="{{ route('admin.reports.stock', ['period' => $key, 'type' => $type]) }}"
                       class="min-h-11 inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold transition-colors {{ $periodInfo['period'] === $key ? 'bg-coffee-800 text-surface' : 'bg-cream-100 text-ink-secondary hover:bg-beige-200 hover:text-coffee-950' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form action="{{ route('admin.reports.stock') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 pt-3.5 border-t border-beige-200 items-end">
                <input type="hidden" name="period" value="custom">

                <div class="sm:col-span-3">
                    <label for="stock-date-from" class="block text-xs font-semibold text-coffee-950 mb-1">Dari Tanggal</label>
                    <input id="stock-date-from" type="date" name="date_from" value="{{ $periodInfo['from_input'] }}"
                           class="w-full min-h-11 px-3 py-2.5 rounded-input bg-surface text-xs text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                </div>

                <div class="sm:col-span-3">
                    <label for="stock-date-to" class="block text-xs font-semibold text-coffee-950 mb-1">Sampai Tanggal</label>
                    <input id="stock-date-to" type="date" name="date_to" value="{{ $periodInfo['to_input'] }}"
                           class="w-full min-h-11 px-3 py-2.5 rounded-input bg-surface text-xs text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                </div>

                <div class="sm:col-span-3">
                    <label for="stock-rep-type" class="block text-xs font-semibold text-coffee-950 mb-1">Tipe Item Stok</label>
                    <select id="stock-rep-type" name="type"
                            class="w-full min-h-11 px-3 py-2.5 rounded-input bg-surface text-xs text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        <option value="all" {{ $type === 'all' ? 'selected' : '' }}>Semua Tipe</option>
                        <option value="bahan" {{ $type === 'bahan' ? 'selected' : '' }}>Bahan Baku</option>
                        <option value="kemasan" {{ $type === 'kemasan' ? 'selected' : '' }}>Kemasan</option>
                        <option value="jadi" {{ $type === 'jadi' ? 'selected' : '' }}>Produk Jadi</option>
                    </select>
                </div>

                <div class="sm:col-span-3">
                    <button type="submit" class="w-full min-h-11 px-4 py-2.5 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 transition-colors">
                        Terapkan
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-surface rounded-card border border-beige-200 shadow-card overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-beige-200 flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <h2 class="text-sm font-semibold text-coffee-950">Rekap Saldo Stok Periodik</h2>
                    <span class="px-2 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-[11px] font-medium text-ink-secondary tabular-nums">
                        {{ $totals['item_count'] }} item
                    </span>
                </div>
            </div>

            @if($rows->isEmpty())
                <div class="p-10 text-center text-xs text-ink-secondary">
                    Tidak ada item stok untuk ditampilkan.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-beige-200 bg-cream-100 text-ink-secondary font-semibold">
                            <tr>
                                <th class="pl-5 sm:pl-6 pr-3.5 py-3.5 whitespace-nowrap">Nama Item</th>
                                <th class="px-3.5 py-3.5 whitespace-nowrap">Tipe</th>
                                <th class="px-3.5 py-3.5 text-right whitespace-nowrap">Stok Awal</th>
                                <th class="px-3.5 py-3.5 text-right whitespace-nowrap">Masuk (IN)</th>
                                <th class="px-3.5 py-3.5 text-right whitespace-nowrap">Keluar (OUT)</th>
                                <th class="pl-3.5 pr-5 sm:pr-6 py-3.5 text-right whitespace-nowrap">Stok Akhir</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-beige-200">
                            @foreach($rows as $row)
                                @php
                                    $dec = $row->unit === 'pcs' ? 0 : 1;
                                    $typeLabel = match ($row->type) {
                                        'bahan' => 'Bahan Baku',
                                        'kemasan' => 'Kemasan',
                                        'jadi' => 'Produk Jadi',
                                        default => ucfirst($row->type),
                                    };
                                @endphp
                                <tr class="hover:bg-cream-100/60">
                                    <td class="pl-5 sm:pl-6 pr-3.5 py-3.5 font-semibold text-ink whitespace-nowrap">
                                        {{ $row->name }}
                                    </td>
                                    <td class="px-3.5 py-3.5 text-ink-secondary whitespace-nowrap">
                                        {{ $typeLabel }}
                                    </td>
                                    <td class="px-3.5 py-3.5 text-right text-ink-secondary tabular-nums whitespace-nowrap">
                                        {{ number_format($row->opening_stock, $dec, ',', '.') }} {{ $row->unit }}
                                    </td>
                                    <td class="px-3.5 py-3.5 text-right font-semibold text-success tabular-nums whitespace-nowrap">
                                        +{{ number_format($row->total_in, $dec, ',', '.') }} {{ $row->unit }}
                                    </td>
                                    <td class="px-3.5 py-3.5 text-right font-semibold text-danger tabular-nums whitespace-nowrap">
                                        -{{ number_format($row->total_out, $dec, ',', '.') }} {{ $row->unit }}
                                    </td>
                                    <td class="pl-3.5 pr-5 sm:pr-6 py-3.5 text-right font-semibold text-coffee-950 tabular-nums whitespace-nowrap">
                                        {{ number_format($row->closing_stock, $dec, ',', '.') }} {{ $row->unit }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $rows->links('vendor.pagination.admin') }}
            @endif
        </div>
    </div>
</x-admin-layout>
