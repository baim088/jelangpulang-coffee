<x-admin-layout>
    <x-slot:title>Restock Pembelian - Admin JelangPulang</x-slot:title>

    @php
        $stockMap = $stockItems->keyBy('id')->map(fn ($s) => [
            'id' => $s->id,
            'name' => $s->name,
            'unit' => $s->unit,
            'current_stock' => $s->current_stock,
        ]);
    @endphp

    <div x-data="{
            createModal: {{ old('_admin_restock_form') === 'create' ? 'true' : 'false' }},
            detailModal: false,
            detailRestock: null,
            stockMap: @js($stockMap),
            rows: [{ stock_item_id: '', purchase_unit: 'kg', purchase_qty: 1, conversion_factor: 1000, subtotal_cost: 0 }],

            addRow() {
                this.rows.push({ stock_item_id: '', purchase_unit: 'pcs', purchase_qty: 1, conversion_factor: 1, subtotal_cost: 0 });
            },

            removeRow(index) {
                if (this.rows.length > 1) {
                    this.rows.splice(index, 1);
                }
            },

            setPreset(row, unit, factor) {
                row.purchase_unit = unit;
                row.conversion_factor = factor;
            },

            baseUnitOf(stockId) {
                return this.stockMap[stockId]?.unit || 'satuan';
            },

            baseQty(row) {
                const q = parseFloat(row.purchase_qty) || 0;
                const f = parseFloat(row.conversion_factor) || 0;
                return Math.round(q * f * 100) / 100;
            },

            unitCost(row) {
                const qty = this.baseQty(row);
                const cost = parseInt(row.subtotal_cost, 10) || 0;
                return qty > 0 ? Math.round(cost / qty) : 0;
            },

            totalCost() {
                return this.rows.reduce((sum, r) => sum + (parseInt(r.subtotal_cost, 10) || 0), 0);
            },

            formatRupiah(n) {
                return new Intl.NumberFormat('id-ID').format(Math.round(n || 0));
            },

            openDetail(data) {
                this.detailRestock = data;
                this.detailModal = true;
            }
         }"
         @keydown.escape.window="createModal = false; detailModal = false"
         class="flex flex-col gap-6">

        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1 class="font-heading text-2xl sm:text-3xl font-bold text-coffee-950 tracking-tight">Restock Pembelian Bahan &amp; Kemasan</h1>
                <p class="text-sm text-ink-secondary mt-1">
                    Catat pembelian dengan konversi satuan beli (kg, liter, slop) ke satuan pakai terkecil serta perbarui harga pokok per satuan.
                </p>
            </div>
            <div class="px-4 py-2.5 rounded-card bg-surface border border-beige-200 shadow-card text-xs shrink-0">
                <span class="text-ink-secondary block">Total Belanja Bulan Ini</span>
                <span class="font-heading text-base font-bold text-coffee-950 tabular-nums">Rp {{ number_format($totalSpentMonth, 0, ',', '.') }}</span>
            </div>
        </div>

        @if($errors->any())
            <div role="alert" class="p-4 rounded-card bg-danger text-surface text-xs space-y-1">
                <p class="font-semibold text-sm">Data restock belum valid</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-surface rounded-card border border-beige-200 shadow-card p-4 sm:p-5">
            <form action="{{ route('admin.restocks') }}" method="GET" data-live-search class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                <div class="sm:col-span-5">
                    <label for="restock-search" class="block text-xs font-semibold text-coffee-950 mb-1">Cari Kode / Pemasok</label>
                    <input id="restock-search" type="text" name="search" value="{{ $search }}"
                           placeholder="Cari kode restock (RST-...) atau catatan pemasok..."
                           class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink placeholder:text-ink-secondary border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                </div>
                <div class="sm:col-span-2">
                    <label for="restock-from" class="block text-xs font-semibold text-coffee-950 mb-1">Dari Tanggal</label>
                    <input id="restock-from" type="date" name="date_from" value="{{ $dateFrom }}"
                           class="w-full min-h-11 px-3 py-2.5 rounded-input bg-surface text-xs text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                </div>
                <div class="sm:col-span-2">
                    <label for="restock-to" class="block text-xs font-semibold text-coffee-950 mb-1">Sampai Tanggal</label>
                    <input id="restock-to" type="date" name="date_to" value="{{ $dateTo }}"
                           class="w-full min-h-11 px-3 py-2.5 rounded-input bg-surface text-xs text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                </div>
                <div class="sm:col-span-3 flex items-center gap-2">
                    <button type="submit" class="flex-1 min-h-11 px-4 py-2.5 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 transition-colors">
                        Terapkan
                    </button>
                    <span data-live-results="reset" class="contents">
                        @if($search !== '' || $dateFrom !== '' || $dateTo !== '')
                            <a href="{{ route('admin.restocks') }}" class="min-h-11 px-4 py-2.5 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950 hover:bg-beige-200 inline-flex items-center">
                                Reset
                            </a>
                        @endif
                    </span>
                </div>
            </form>
        </div>

        <div data-live-results="results" class="bg-surface rounded-card border border-beige-200 shadow-card overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-beige-200 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <h2 class="text-sm font-semibold text-coffee-950">Riwayat Restock Pembelian</h2>
                    <span class="px-2 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-[11px] font-medium text-ink-secondary tabular-nums">
                        {{ $restocks->total() }} nota
                    </span>
                </div>
                <button type="button"
                        @click="createModal = true"
                        class="min-h-11 px-4 py-2 rounded-full bg-coffee-800 text-surface hover:bg-coffee-950 transition-colors inline-flex items-center justify-center gap-2 text-xs font-semibold shrink-0">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14" />
                        <path d="M12 5v14" />
                    </svg>
                    <span>Catat Restock</span>
                </button>
            </div>

            @if($restocks->isEmpty())
                <div class="p-10 text-center text-xs text-ink-secondary">
                    Belum ada riwayat restock pembelian yang tercatat.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-beige-200 bg-cream-100 text-ink-secondary font-semibold">
                            <tr>
                                <th class="pl-5 sm:pl-6 pr-3.5 py-3.5 whitespace-nowrap">Kode Nota</th>
                                <th class="px-3.5 py-3.5 whitespace-nowrap">Tanggal</th>
                                <th class="px-3.5 py-3.5 whitespace-nowrap">Pemasok / Catatan</th>
                                <th class="px-3.5 py-3.5 text-center whitespace-nowrap">Jumlah Item</th>
                                <th class="px-3.5 py-3.5 text-right whitespace-nowrap">Total Belanja</th>
                                <th class="px-3.5 py-3.5 whitespace-nowrap">Dicatat Oleh</th>
                                <th class="pl-3.5 pr-5 sm:pr-6 py-3.5 text-right whitespace-nowrap">Detail</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-beige-200">
                            @foreach($restocks as $restock)
                                @php
                                    $detailPayload = [
                                        'code' => $restock->code,
                                        'date' => $restock->restock_date?->format('d M Y'),
                                        'supplier_note' => $restock->supplier_note ?: '-',
                                        'total_cost' => $restock->total_cost,
                                        'creator' => $restock->creator?->name ?? '-',
                                        'items' => $restock->items->map(fn ($it) => [
                                            'name' => $it->stockItem?->name ?? 'Item terhapus',
                                            'base_unit' => $it->stockItem?->unit ?? '',
                                            'purchase_qty' => $it->purchase_qty,
                                            'purchase_unit' => $it->purchase_unit,
                                            'conversion_factor' => $it->conversion_factor,
                                            'qty_in_base_unit' => $it->qty_in_base_unit,
                                            'unit_cost' => $it->unit_cost,
                                            'subtotal_cost' => $it->subtotal_cost,
                                        ])->values()->all(),
                                    ];
                                @endphp
                                <tr class="hover:bg-cream-100/60">
                                    <td class="pl-5 sm:pl-6 pr-3.5 py-3.5 font-semibold text-coffee-950 tabular-nums whitespace-nowrap">
                                        {{ $restock->code }}
                                    </td>
                                    <td class="px-3.5 py-3.5 text-ink whitespace-nowrap tabular-nums">
                                        {{ $restock->restock_date?->format('d/m/Y') }}
                                    </td>
                                    <td class="px-3.5 py-3.5 text-ink-secondary">
                                        {{ $restock->supplier_note ?: '-' }}
                                    </td>
                                    <td class="px-3.5 py-3.5 text-center tabular-nums whitespace-nowrap">
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-coffee-950 font-medium">
                                            {{ $restock->items_count }} item
                                        </span>
                                    </td>
                                    <td class="px-3.5 py-3.5 text-right font-semibold text-coffee-950 tabular-nums whitespace-nowrap">
                                        Rp {{ number_format($restock->total_cost, 0, ',', '.') }}
                                    </td>
                                    <td class="px-3.5 py-3.5 text-ink-secondary whitespace-nowrap">
                                        {{ $restock->creator?->name ?? 'Sistem' }}
                                    </td>
                                    <td class="pl-3.5 pr-5 sm:pr-6 py-3.5 text-right whitespace-nowrap">
                                        <button type="button"
                                                @click="openDetail({{ \Illuminate\Support\Js::encode($detailPayload) }})"
                                                class="min-h-11 px-3.5 rounded-input bg-cream-100 border border-beige-200 text-coffee-950 hover:bg-beige-200 font-semibold transition-colors">
                                            Lihat Nota
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $restocks->links('vendor.pagination.admin') }}
            @endif
        </div>

        {{-- Modal Catat Restock --}}
        <div x-cloak x-show="createModal" role="dialog" aria-modal="true" aria-labelledby="create-restock-title"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60">
            <div class="bg-surface rounded-modal max-w-3xl w-[92%] sm:w-full p-6 sm:p-7 shadow-modal border border-beige-200 space-y-5 max-h-[90vh] overflow-y-auto" @click.away="createModal = false">
                <div class="flex items-center justify-between border-b border-beige-200 pb-3">
                    <div>
                        <h2 id="create-restock-title" class="font-heading text-lg font-semibold text-coffee-950">Catat Restock Pembelian</h2>
                        <p class="text-xs text-ink-secondary mt-0.5">Stok otomatis bertambah dalam satuan pakai terkecil &amp; dicatat sebagai mutasi IN.</p>
                    </div>
                    <button type="button" @click="createModal = false" aria-label="Tutup modal" class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full text-ink-secondary hover:bg-cream-100">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>

                <form action="{{ route('admin.restocks.store') }}" method="POST" class="space-y-5">
                    @csrf
                    <input type="hidden" name="_admin_restock_form" value="create">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="restock_date" class="block text-xs font-semibold text-coffee-950 mb-1.5">Tanggal Pembelian <span class="text-danger">*</span></label>
                            <input id="restock_date" type="date" name="restock_date" value="{{ old('restock_date', now()->format('Y-m-d')) }}" required
                                   class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        </div>
                        <div>
                            <label for="supplier_note" class="block text-xs font-semibold text-coffee-950 mb-1.5">Catatan Pemasok / No. Faktur</label>
                            <input id="supplier_note" type="text" name="supplier_note" value="{{ old('supplier_note') }}"
                                   placeholder="Contoh: Roastery Senja / Nota #INV-042"
                                   class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-coffee-950">Daftar Item yang Dibeli</span>
                            <button type="button" @click="addRow()" class="min-h-9 px-3.5 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950 hover:bg-beige-200">
                                + Tambah Baris
                            </button>
                        </div>

                        <template x-for="(row, index) in rows" :key="index">
                            <div class="p-4 rounded-card bg-cream-100 border border-beige-200 space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-semibold text-coffee-800" x-text="'Baris #' + (index + 1)"></span>
                                    <button type="button" x-show="rows.length > 1" @click="removeRow(index)" class="text-xs font-semibold text-danger hover:underline">
                                        Hapus Baris
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                                    <div class="sm:col-span-6">
                                        <label class="block text-[11px] font-semibold text-coffee-950 mb-1">Item Stok <span class="text-danger">*</span></label>
                                        <select :name="'items[' + index + '][stock_item_id]'" x-model="row.stock_item_id" required
                                                class="w-full min-h-11 px-3 py-2 rounded-input bg-surface text-xs text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                                            <option value="">-- Pilih Bahan / Kemasan / Produk Jadi --</option>
                                            @foreach($stockItems as $si)
                                                <option value="{{ $si->id }}">[{{ $si->type }}] {{ $si->name }} ({{ $si->unit }})</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="sm:col-span-3">
                                        <label class="block text-[11px] font-semibold text-coffee-950 mb-1">Satuan Beli <span class="text-danger">*</span></label>
                                        <input type="text" :name="'items[' + index + '][purchase_unit]'" x-model="row.purchase_unit" required placeholder="kg / slop / pcs"
                                               class="w-full min-h-11 px-3 py-2 rounded-input bg-surface text-xs text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                                    </div>

                                    <div class="sm:col-span-3">
                                        <label class="block text-[11px] font-semibold text-coffee-950 mb-1">Jumlah Beli <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" min="0.01" :name="'items[' + index + '][purchase_qty]'" x-model="row.purchase_qty" required
                                               class="w-full min-h-11 px-3 py-2 rounded-input bg-surface text-xs text-ink tabular-nums border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                                    <div class="sm:col-span-5">
                                        <label class="block text-[11px] font-semibold text-coffee-950 mb-1">
                                            Konversi per 1 Satuan Beli &rarr; <span x-text="baseUnitOf(row.stock_item_id)"></span>
                                        </label>
                                        <input type="number" step="0.01" min="0.01" :name="'items[' + index + '][conversion_factor]'" x-model="row.conversion_factor" required
                                               class="w-full min-h-11 px-3 py-2 rounded-input bg-surface text-xs text-ink tabular-nums border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                                    </div>

                                    <div class="sm:col-span-4">
                                        <label class="block text-[11px] font-semibold text-coffee-950 mb-1">Total Harga Beli Baris (Rp) <span class="text-danger">*</span></label>
                                        <input type="number" min="0" :name="'items[' + index + '][subtotal_cost]'" x-model="row.subtotal_cost" required
                                               class="w-full min-h-11 px-3 py-2 rounded-input bg-surface text-xs text-ink tabular-nums border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                                    </div>

                                    <div class="sm:col-span-3 text-[11px] text-ink-secondary bg-surface border border-beige-200 rounded-input p-2.5 tabular-nums">
                                        <div>Masuk: <strong class="text-coffee-950" x-text="formatRupiah(baseQty(row)) + ' ' + baseUnitOf(row.stock_item_id)"></strong></div>
                                        <div>Rp <span x-text="formatRupiah(unitCost(row))"></span> / <span x-text="baseUnitOf(row.stock_item_id)"></span></div>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-1.5 text-[11px]">
                                    <span class="text-ink-secondary mr-1">Preset:</span>
                                    <button type="button" @click="setPreset(row, 'kg', 1000)" class="px-2.5 py-1 rounded-full bg-surface border border-beige-200 hover:bg-beige-200 text-coffee-950">1 kg = 1.000 g</button>
                                    <button type="button" @click="setPreset(row, 'liter', 1000)" class="px-2.5 py-1 rounded-full bg-surface border border-beige-200 hover:bg-beige-200 text-coffee-950">1 L = 1.000 ml</button>
                                    <button type="button" @click="setPreset(row, 'slop', 50)" class="px-2.5 py-1 rounded-full bg-surface border border-beige-200 hover:bg-beige-200 text-coffee-950">1 slop = 50 pcs</button>
                                    <button type="button" @click="setPreset(row, 'pcs', 1)" class="px-2.5 py-1 rounded-full bg-surface border border-beige-200 hover:bg-beige-200 text-coffee-950">1:1 langsung</button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-beige-200">
                        <div class="text-xs">
                            <span class="text-ink-secondary">Total Nota Pembelian:</span>
                            <span class="font-heading text-base font-bold text-coffee-950 tabular-nums ml-1" x-text="'Rp ' + formatRupiah(totalCost())"></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="createModal = false" class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950">Batal</button>
                            <button type="submit" class="min-h-11 px-5 py-2 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950">Simpan Restock</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Detail Nota Restock --}}
        <div x-cloak x-show="detailModal" role="dialog" aria-modal="true" aria-labelledby="detail-restock-title"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60">
            <div class="bg-surface rounded-modal max-w-2xl w-[92%] sm:w-full p-6 sm:p-7 shadow-modal border border-beige-200 space-y-4 max-h-[90vh] overflow-y-auto" @click.away="detailModal = false">
                <div class="flex items-center justify-between border-b border-beige-200 pb-3">
                    <div>
                        <h2 id="detail-restock-title" class="font-heading text-lg font-semibold text-coffee-950" x-text="'Nota Restock ' + (detailRestock?.code || '')"></h2>
                        <p class="text-xs text-ink-secondary mt-0.5" x-text="(detailRestock?.date || '') + ' · ' + (detailRestock?.supplier_note || '')"></p>
                    </div>
                    <button type="button" @click="detailModal = false" aria-label="Tutup detail" class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full text-ink-secondary hover:bg-cream-100">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>

                <div class="overflow-x-auto border border-beige-200 rounded-card">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-cream-100 border-b border-beige-200 text-ink-secondary font-semibold">
                            <tr>
                                <th class="p-3">Item Stok</th>
                                <th class="p-3 text-right">Beli</th>
                                <th class="p-3 text-right">Masuk Satuan Pakai</th>
                                <th class="p-3 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-beige-200">
                            <template x-for="(it, idx) in (detailRestock?.items || [])" :key="idx">
                                <tr>
                                    <td class="p-3 font-semibold text-ink" x-text="it.name"></td>
                                    <td class="p-3 text-right tabular-nums text-ink-secondary" x-text="it.purchase_qty + ' ' + it.purchase_unit + ' (×' + it.conversion_factor + ')'"></td>
                                    <td class="p-3 text-right tabular-nums font-semibold text-success" x-text="'+' + formatRupiah(it.qty_in_base_unit) + ' ' + it.base_unit"></td>
                                    <td class="p-3 text-right tabular-nums font-semibold text-coffee-950" x-text="'Rp ' + formatRupiah(it.subtotal_cost)"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <div class="flex items-center justify-between pt-2 border-t border-beige-200 text-xs">
                    <span class="text-ink-secondary" x-text="'Dicatat oleh: ' + (detailRestock?.creator || '-')"></span>
                    <span class="font-heading text-base font-bold text-coffee-950 tabular-nums" x-text="'Total: Rp ' + formatRupiah(detailRestock?.total_cost)"></span>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
