<x-admin-layout>
    <x-slot:title>Jurnal Mutasi Stok - Admin JelangPulang</x-slot:title>

    <div class="flex flex-col gap-6">
        <div>
            <h1 class="font-heading text-2xl sm:text-3xl font-bold text-coffee-950 tracking-tight">Jurnal Mutasi Stok (Append-Only)</h1>
            <p class="text-sm text-ink-secondary mt-1">
                Riwayat kronologis setiap pergerakan stok masuk (IN) dan keluar (OUT) dari restock, pesanan, opname, maupun pembatalan.
            </p>
        </div>

        <div class="bg-surface rounded-card border border-beige-200 shadow-card p-4 sm:p-5 flex flex-col gap-3.5">
            <div class="flex flex-wrap items-center gap-2">
                @foreach([
                    'all' => 'Semua (' . $counts['all'] . ')',
                    'IN' => 'Masuk / IN (' . $counts['in'] . ')',
                    'OUT' => 'Keluar / OUT (' . $counts['out'] . ')',
                ] as $key => $label)
                    <a href="{{ route('admin.stock_movements', ['direction' => $key, 'source_type' => $sourceType, 'stock_item_id' => $stockItemId, 'date_from' => $dateFrom, 'date_to' => $dateTo]) }}"
                       class="min-h-11 inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold transition-colors tabular-nums {{ $direction === $key ? 'bg-coffee-800 text-surface' : 'bg-cream-100 text-ink-secondary hover:bg-beige-200 hover:text-coffee-950' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form action="{{ route('admin.stock_movements') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 pt-3.5 border-t border-beige-200 items-end">
                <input type="hidden" name="direction" value="{{ $direction }}">

                <div class="sm:col-span-4">
                    <label for="mv-item" class="block text-xs font-semibold text-coffee-950 mb-1">Item Stok</label>
                    <select id="mv-item" name="stock_item_id"
                            class="w-full min-h-11 px-3 py-2.5 rounded-input bg-surface text-xs text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        <option value="all" {{ $stockItemId === 'all' ? 'selected' : '' }}>Semua Item</option>
                        @foreach($stockItems as $si)
                            <option value="{{ $si->id }}" {{ (string) $stockItemId === (string) $si->id ? 'selected' : '' }}>{{ $si->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="mv-source" class="block text-xs font-semibold text-coffee-950 mb-1">Sumber Mutasi</label>
                    <select id="mv-source" name="source_type"
                            class="w-full min-h-11 px-3 py-2.5 rounded-input bg-surface text-xs text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        <option value="all" {{ $sourceType === 'all' ? 'selected' : '' }}>Semua Sumber</option>
                        <option value="restock" {{ $sourceType === 'restock' ? 'selected' : '' }}>Restock</option>
                        <option value="order" {{ $sourceType === 'order' ? 'selected' : '' }}>Pesanan</option>
                        <option value="adjustment" {{ $sourceType === 'adjustment' ? 'selected' : '' }}>Stock Opname</option>
                        <option value="void" {{ $sourceType === 'void' ? 'selected' : '' }}>Void Pesanan</option>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="mv-from" class="block text-xs font-semibold text-coffee-950 mb-1">Dari</label>
                    <input id="mv-from" type="date" name="date_from" value="{{ $dateFrom }}"
                           class="w-full min-h-11 px-3 py-2.5 rounded-input bg-surface text-xs text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                </div>

                <div class="sm:col-span-2">
                    <label for="mv-to" class="block text-xs font-semibold text-coffee-950 mb-1">Sampai</label>
                    <input id="mv-to" type="date" name="date_to" value="{{ $dateTo }}"
                           class="w-full min-h-11 px-3 py-2.5 rounded-input bg-surface text-xs text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                </div>

                <div class="sm:col-span-2 flex items-center gap-2">
                    <button type="submit" class="flex-1 min-h-11 px-4 py-2.5 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 transition-colors">
                        Terapkan
                    </button>
                    @if($direction !== 'all' || $sourceType !== 'all' || $stockItemId !== 'all' || $dateFrom !== '' || $dateTo !== '')
                        <a href="{{ route('admin.stock_movements') }}" class="min-h-11 px-3 py-2.5 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950 hover:bg-beige-200 inline-flex items-center">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="bg-surface rounded-card border border-beige-200 shadow-card overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-beige-200 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <h2 class="text-sm font-semibold text-coffee-950">Log Mutasi Stok</h2>
                    <span class="px-2 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-[11px] font-medium text-ink-secondary tabular-nums">
                        {{ $movements->total() }} mutasi
                    </span>
                </div>
            </div>

            @if($movements->isEmpty())
                <div class="p-10 text-center text-xs text-ink-secondary">
                    Belum ada catatan mutasi stok sesuai filter saat ini.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-beige-200 bg-cream-100 text-ink-secondary font-semibold">
                            <tr>
                                <th class="pl-5 sm:pl-6 pr-3.5 py-3.5 whitespace-nowrap">Waktu</th>
                                <th class="px-3.5 py-3.5 whitespace-nowrap">Item Stok</th>
                                <th class="px-3.5 py-3.5 text-center whitespace-nowrap">Arah</th>
                                <th class="px-3.5 py-3.5 whitespace-nowrap">Sumber</th>
                                <th class="px-3.5 py-3.5 text-right whitespace-nowrap">Jumlah</th>
                                <th class="px-3.5 py-3.5 text-right whitespace-nowrap">Saldo Akhir</th>
                                <th class="pl-3.5 pr-5 sm:pr-6 py-3.5 whitespace-nowrap">Pelaku</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-beige-200">
                            @foreach($movements as $mv)
                                @php
                                    $unit = $mv->stockItem?->unit ?? '';
                                    $dec = $unit === 'pcs' ? 0 : 1;
                                    $sourceLabel = match ($mv->source_type) {
                                        'restock' => 'Restock',
                                        'order' => 'Pesanan',
                                        'adjustment' => 'Stock Opname',
                                        'void' => 'Void Pesanan',
                                        default => ucfirst($mv->source_type),
                                    };
                                @endphp
                                <tr class="hover:bg-cream-100/60">
                                    <td class="pl-5 sm:pl-6 pr-3.5 py-3.5 text-ink-secondary tabular-nums whitespace-nowrap">
                                        {{ $mv->occurred_at?->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="px-3.5 py-3.5 font-semibold text-ink whitespace-nowrap">
                                        {{ $mv->stockItem?->name ?? 'Item terhapus' }}
                                    </td>
                                    <td class="px-3.5 py-3.5 text-center whitespace-nowrap">
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $mv->direction === 'IN' ? 'bg-success text-surface' : 'bg-danger text-surface' }}">
                                            {{ $mv->direction }}
                                        </span>
                                    </td>
                                    <td class="px-3.5 py-3.5 whitespace-nowrap">
                                        <span class="text-coffee-950 font-medium">{{ $sourceLabel }}</span>
                                        @if($mv->source_id)
                                            <span class="text-ink-secondary tabular-nums">#{{ $mv->source_id }}</span>
                                        @endif
                                    </td>
                                    <td class="px-3.5 py-3.5 text-right font-semibold tabular-nums whitespace-nowrap {{ $mv->direction === 'IN' ? 'text-success' : 'text-danger' }}">
                                        {{ $mv->direction === 'IN' ? '+' : '-' }}{{ number_format($mv->qty, $dec, ',', '.') }} {{ $unit }}
                                    </td>
                                    <td class="px-3.5 py-3.5 text-right font-semibold text-coffee-950 tabular-nums whitespace-nowrap">
                                        {{ number_format($mv->balance_after, $dec, ',', '.') }} {{ $unit }}
                                    </td>
                                    <td class="pl-3.5 pr-5 sm:pr-6 py-3.5 text-ink-secondary whitespace-nowrap">
                                        {{ $mv->creator?->name ?? 'Sistem' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $movements->links('vendor.pagination.admin') }}
            @endif
        </div>
    </div>
</x-admin-layout>
