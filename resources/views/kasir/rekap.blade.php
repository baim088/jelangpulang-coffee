<x-kasir-layout>
    <x-slot name="title">Rekap Shift Kasir - JelangPulang</x-slot>

    <div class="flex flex-col gap-6">

        <div>
            <h1 class="font-heading text-2xl sm:text-3xl font-bold text-coffee-950 tracking-tight">Rekap Shift Kasir</h1>
            <p class="text-sm text-ink-secondary max-w-2xl mt-1">
                Laporan transaksi shift berjalan untuk rekonsiliasi laci kas tunai dan verifikasi transaksi QRIS toko.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4 p-4 rounded-card bg-surface border border-beige-200 shadow-card">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-input bg-cream-100 flex items-center justify-center text-coffee-800 shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-medium text-ink-secondary">Kasir Aktif</p>
                    <p class="text-sm font-semibold text-ink truncate">{{ auth()->user()->name }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-input bg-cream-100 flex items-center justify-center text-coffee-800 shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                        <line x1="16" x2="16" y1="2" y2="6" />
                        <line x1="8" x2="8" y1="2" y2="6" />
                        <line x1="3" x2="21" y1="10" y2="10" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-medium text-ink-secondary">Tanggal</p>
                    <p class="text-sm font-semibold text-ink truncate tabular-nums">{{ now()->isoFormat('D MMMM Y') }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-4 xl:p-5 rounded-card bg-surface border border-beige-200 shadow-card flex flex-col justify-between">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-medium text-ink-secondary">Total Omzet Hari Ini</span>
                    <svg class="w-5 h-5 text-coffee-800 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="20" height="12" x="2" y="6" rx="2" />
                        <circle cx="12" cy="12" r="2" />
                        <path d="M6 12h.01M18 12h.01" />
                    </svg>
                </div>
                <div class="mt-3">
                    <span class="font-heading text-xl xl:text-2xl font-bold text-coffee-950 block whitespace-nowrap tabular-nums">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</span>
                    <p class="text-xs text-ink-secondary mt-1 tabular-nums">{{ $totalTransaksi }} pesanan terselesaikan</p>
                </div>
            </div>

            <div class="p-4 xl:p-5 rounded-card bg-surface border border-beige-200 shadow-card flex flex-col justify-between">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-medium text-ink-secondary">Total Kas Tunai (Cash)</span>
                    <svg class="w-5 h-5 text-coffee-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1" />
                        <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4" />
                    </svg>
                </div>
                <div class="mt-3">
                    <span class="font-heading text-xl xl:text-2xl font-bold text-coffee-800 block whitespace-nowrap tabular-nums">Rp {{ number_format($totalCash, 0, ',', '.') }}</span>
                    <p class="text-xs text-ink-secondary mt-1 tabular-nums">{{ $orders->where('payment_method', 'cash')->count() }} transaksi uang fisik</p>
                </div>
            </div>

            <div class="p-4 xl:p-5 rounded-card bg-surface border border-beige-200 shadow-card flex flex-col justify-between">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-medium text-ink-secondary">Total QRIS</span>
                    <svg class="w-5 h-5 text-info shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="5" height="5" x="3" y="3" rx="1" />
                        <rect width="5" height="5" x="16" y="3" rx="1" />
                        <rect width="5" height="5" x="3" y="16" rx="1" />
                        <path d="M21 16h-3a2 2 0 0 0-2 2v3" />
                        <path d="M21 21v.01" />
                        <path d="M12 7v3a2 2 0 0 1-2 2H7" />
                        <path d="M3 12h.01" />
                        <path d="M12 3h.01" />
                        <path d="M12 16v.01" />
                        <path d="M16 12h1" />
                        <path d="M21 12v.01" />
                        <path d="M12 21v-1" />
                    </svg>
                </div>
                <div class="mt-3">
                    <span class="font-heading text-xl xl:text-2xl font-bold text-info block whitespace-nowrap tabular-nums">Rp {{ number_format($totalQris, 0, ',', '.') }}</span>
                    <p class="text-xs text-ink-secondary mt-1 tabular-nums">{{ $orders->where('payment_method', 'qris')->count() }} transaksi digital</p>
                </div>
            </div>

            <div class="p-4 xl:p-5 rounded-card bg-surface border border-beige-200 shadow-card flex flex-col justify-between">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-medium text-ink-secondary">Pesanan Dibatalkan</span>
                    <svg class="w-5 h-5 text-danger shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <path d="m15 9-6 6" />
                        <path d="m9 9 6 6" />
                    </svg>
                </div>
                <div class="mt-3">
                    <span class="font-heading text-xl xl:text-2xl font-bold text-danger block whitespace-nowrap tabular-nums">{{ $cancelledOrders }}</span>
                    <p class="text-xs text-ink-secondary mt-1">Stok telah dikembalikan</p>
                </div>
            </div>
        </div>

        @php
            $rekapRows = $orders->map(fn ($ord) => [
                'query' => strtolower($ord->order_no . ' ' . $ord->customer_name),
                'method' => $ord->payment_method,
            ])->values();
        @endphp

        <section aria-labelledby="rekap-list-heading"
                 x-data="rekapTableFilter({{ \Illuminate\Support\Js::from($rekapRows) }})"
                 class="bg-surface rounded-card border border-beige-200 shadow-card p-5 sm:p-6 flex flex-col gap-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 id="rekap-list-heading" class="font-heading text-lg font-semibold text-coffee-950">Daftar Transaksi Lunas Shift Ini</h2>
                    <p class="text-xs text-ink-secondary mt-0.5">Rincian seluruh pesanan yang telah diproses dan terverifikasi lunas.</p>
                </div>

                <div class="flex items-center gap-2 print:hidden shrink-0">
                    <button type="button" onclick="window.print()" class="min-h-11 px-5 py-2.5 rounded-full bg-coffee-800 text-surface hover:bg-coffee-950 transition-colors inline-flex items-center gap-2 text-xs font-semibold shadow-card">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="6 9 6 2 18 2 18 9" />
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                            <rect width="12" height="8" x="6" y="14" />
                        </svg>
                        <span>Cetak Laporan Rekap</span>
                    </button>
                </div>
            </div>

            @if($orders->isEmpty())
                <div class="py-10 text-center flex flex-col items-center">
                    <div class="w-12 h-12 rounded-full bg-cream-100 text-coffee-700 flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                            <path d="M8 7h8" />
                            <path d="M8 11h8" />
                        </svg>
                    </div>
                    <p class="text-sm font-medium text-ink">Belum ada transaksi lunas pada shift hari ini.</p>
                    <p class="text-xs text-ink-secondary mt-1 max-w-sm">Transaksi dari POS Walk-in atau pesanan self-order yang sudah diverifikasi akan tampil di sini.</p>
                    <div class="mt-4 flex flex-wrap items-center justify-center gap-2 print:hidden">
                        <a href="{{ route('kasir.pos') }}" class="min-h-11 inline-flex items-center px-4 py-2 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 transition-colors">
                            Buka POS / Walk-in
                        </a>
                        <a href="{{ route('kasir.antrean') }}" class="min-h-11 inline-flex items-center px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-coffee-950 text-xs font-semibold hover:bg-beige-200 transition-colors">
                            Lihat Antrean
                        </a>
                    </div>
                </div>
            @else
                <div class="flex flex-col md:flex-row md:items-center gap-3 pt-3.5 border-t border-beige-200 print:hidden">
                    <div class="flex-1 min-w-0 relative flex items-center">
                        <label for="rekap-search" class="sr-only">Cari nomor pesanan atau nama pemesan</label>
                        <svg class="w-4 h-4 absolute left-3.5 text-ink-secondary pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                        <input id="rekap-search"
                               type="text"
                               x-model="search"
                               placeholder="Cari No. Pesanan atau Nama Pemesan..."
                               class="w-full min-h-11 pl-10 pr-4 py-2.5 rounded-input bg-surface text-sm text-ink placeholder:text-ink-secondary focus:outline-none focus:ring-2 focus:ring-coffee-800 border border-beige-300">
                    </div>

                    <div class="w-full md:w-48 shrink-0">
                        <label for="rekap-method" class="sr-only">Filter metode pembayaran</label>
                        <select id="rekap-method"
                                x-model="method"
                                class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink focus:outline-none focus:ring-2 focus:ring-coffee-800 border border-beige-300">
                            <option value="all">Semua Metode</option>
                            <option value="cash">Tunai</option>
                            <option value="qris">QRIS</option>
                        </select>
                    </div>

                    <button type="button"
                            x-cloak
                            x-show="hasActiveFilter"
                            @click="resetFilters()"
                            aria-label="Reset filter"
                            class="min-h-11 min-w-11 px-3.5 rounded-full bg-cream-100 border border-beige-200 text-ink-secondary hover:bg-beige-200 hover:text-coffee-950 transition-colors inline-flex items-center justify-center gap-1.5 text-xs font-semibold shrink-0">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                        <span>Reset</span>
                    </button>
                </div>

                <div x-show="filteredCount > 0" class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-beige-200 bg-cream-100 text-ink-secondary font-semibold">
                            <tr>
                                <th class="p-3">Waktu</th>
                                <th class="p-3">No. Pesanan</th>
                                <th class="p-3">Nama Pemesan</th>
                                <th class="p-3">Kanal / Meja</th>
                                <th class="p-3">Metode</th>
                                <th class="p-3 text-right">Nominal</th>
                                <th class="p-3 text-center">Status</th>
                                <th class="p-3 text-center print:hidden">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-beige-200">
                            @foreach($orders as $ord)
                                <tr x-show="matches({{ \Illuminate\Support\Js::from(strtolower($ord->order_no . ' ' . $ord->customer_name)) }}, '{{ $ord->payment_method }}')"
                                    class="hover:bg-cream-100/60 transition-colors">
                                    <td class="p-3 text-ink-secondary whitespace-nowrap tabular-nums">{{ $ord->created_at->format('H:i') }} WIB</td>
                                    <td class="p-3 font-semibold text-coffee-950 whitespace-nowrap tabular-nums">{{ $ord->order_no }}</td>
                                    <td class="p-3 font-medium text-ink">{{ $ord->customer_name }}</td>
                                    <td class="p-3 text-ink-secondary">
                                        {{ $ord->table_no ? 'Meja ' . $ord->table_no : 'Takeaway' }}
                                        <span class="text-xs text-ink-secondary block">({{ $ord->channel === 'self_order' ? 'Self-Order' : 'POS Walk-in' }})</span>
                                    </td>
                                    <td class="p-3 font-semibold text-coffee-800 whitespace-nowrap">
                                        {{ $ord->payment_method === 'cash' ? 'Tunai' : 'QRIS' }}
                                    </td>
                                    <td class="p-3 text-right font-semibold text-ink whitespace-nowrap tabular-nums">
                                        Rp {{ number_format($ord->total, 0, ',', '.') }}
                                    </td>
                                    <td class="p-3 text-center whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $ord->status === 'selesai' ? 'bg-success text-surface' : 'bg-info text-surface' }}">
                                            {{ ucfirst($ord->status) }}
                                        </span>
                                    </td>
                                    <td class="p-3 text-center print:hidden">
                                        <a href="{{ route('kasir.struk', $ord->order_no) }}"
                                           target="_blank"
                                           aria-label="Cetak struk pesanan {{ $ord->order_no }}"
                                           class="min-h-11 px-3.5 py-2 rounded-input bg-cream-100 border border-beige-200 text-coffee-950 hover:bg-coffee-800 hover:text-surface text-xs font-semibold inline-flex items-center gap-1.5 transition-colors">
                                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <polyline points="6 9 6 2 18 2 18 9" />
                                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                                                <rect width="12" height="8" x="6" y="14" />
                                            </svg>
                                            <span>Struk</span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div x-cloak x-show="filteredCount === 0" class="py-10 text-center flex flex-col items-center gap-2 print:hidden">
                    <p class="text-sm font-medium text-ink">Tidak ada transaksi yang cocok dengan filter saat ini.</p>
                    <button type="button" @click="resetFilters()" class="mt-1 min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950 hover:bg-beige-200 transition-colors">
                        Tampilkan Semua Transaksi
                    </button>
                </div>
            @endif
        </section>

    </div>

    @push('scripts')
    <script>
        function rekapTableFilter(rows) {
            return {
                rows: Array.isArray(rows) ? rows : [],
                search: '',
                method: 'all',

                get hasActiveFilter() {
                    return this.search.trim() !== '' || this.method !== 'all';
                },

                get filteredCount() {
                    return this.rows.filter((row) => this.matches(row.query, row.method)).length;
                },

                matches(queryText, paymentMethod) {
                    const q = this.search.trim().toLowerCase();
                    if (this.method !== 'all' && paymentMethod !== this.method) {
                        return false;
                    }
                    if (q !== '' && !String(queryText || '').includes(q)) {
                        return false;
                    }
                    return true;
                },

                resetFilters() {
                    this.search = '';
                    this.method = 'all';
                },
            };
        }
    </script>
    @endpush
</x-kasir-layout>
