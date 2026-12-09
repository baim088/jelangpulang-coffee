<x-admin-layout>
    <x-slot:title>Stock Opname - Admin JelangPulang</x-slot:title>

    @php
        $stockMap = $stockItems->keyBy('id')->map(fn ($s) => [
            'id' => $s->id,
            'name' => $s->name,
            'unit' => $s->unit,
            'current_stock' => $s->current_stock,
        ]);
    @endphp

    <div x-data="{
            createModal: {{ old('_admin_opname_form') === 'create' ? 'true' : 'false' }},
            stockMap: @js($stockMap),
            selectedId: @js(old('stock_item_id', '')),
            physicalQty: @js(old('physical_qty', 0)),
            reasonText: @js(old('reason', '')),

            selectedItem() {
                return this.stockMap[this.selectedId] || null;
            },

            systemQty() {
                return this.selectedItem() ? parseFloat(this.selectedItem().current_stock) : 0;
            },

            diffQty() {
                const phys = parseFloat(this.physicalQty);
                if (isNaN(phys) || !this.selectedItem()) return 0;
                return Math.round((phys - this.systemQty()) * 100) / 100;
            },

            syncPhysicalFromSelected() {
                if (this.selectedItem()) {
                    this.physicalQty = this.selectedItem().current_stock;
                }
            }
         }"
         @keydown.escape.window="createModal = false"
         class="flex flex-col gap-6">

        <div>
            <h1 class="font-heading text-2xl sm:text-3xl font-bold text-coffee-950 tracking-tight">Stock Opname &amp; Penyesuaian</h1>
            <p class="text-sm text-ink-secondary mt-1">
                Cocokkan stok fisik di gudang/bar dengan saldo sistem; setiap selisih otomatis tercatat pada jurnal mutasi dengan alasan wajib.
            </p>
        </div>

        @if($errors->any())
            <div role="alert" class="p-4 rounded-card bg-danger text-surface text-xs space-y-1">
                <p class="font-semibold text-sm">Data Stock Opname belum valid</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-surface rounded-card border border-beige-200 shadow-card p-4 sm:p-5">
            <form action="{{ route('admin.opname') }}" method="GET" data-live-search class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                <div class="sm:col-span-5">
                    <label for="opname-item-filter" class="block text-xs font-semibold text-coffee-950 mb-1">Filter Item Stok</label>
                    <select id="opname-item-filter" name="stock_item_id"
                            class="w-full min-h-11 px-3 py-2.5 rounded-input bg-surface text-xs text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        <option value="all" {{ $stockItemId === 'all' ? 'selected' : '' }}>Semua Item Stok</option>
                        @foreach($stockItems as $si)
                            <option value="{{ $si->id }}" {{ (string) $stockItemId === (string) $si->id ? 'selected' : '' }}>{{ $si->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-4">
                    <label for="opname-search" class="block text-xs font-semibold text-coffee-950 mb-1">Cari Alasan / Nama Item</label>
                    <input id="opname-search" type="text" name="search" value="{{ $search }}"
                           placeholder="Contoh: tumpah, selisih hitung..."
                           class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink placeholder:text-ink-secondary border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                </div>

                <div class="sm:col-span-3 flex items-center gap-2">
                    <button type="submit" class="flex-1 min-h-11 px-4 py-2.5 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 transition-colors">
                        Terapkan
                    </button>
                    <span data-live-results="reset" class="contents">
                        @if($search !== '' || $stockItemId !== 'all')
                            <a href="{{ route('admin.opname') }}" class="min-h-11 px-4 py-2.5 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950 hover:bg-beige-200 inline-flex items-center">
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
                    <h2 class="text-sm font-semibold text-coffee-950">Riwayat Penyesuaian Stock Opname</h2>
                    <span class="px-2 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-[11px] font-medium text-ink-secondary tabular-nums">
                        {{ $adjustments->total() }} catatan
                    </span>
                </div>
                <button type="button"
                        @click="createModal = true"
                        class="min-h-11 px-4 py-2 rounded-full bg-coffee-800 text-surface hover:bg-coffee-950 transition-colors inline-flex items-center justify-center gap-2 text-xs font-semibold shrink-0">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14" />
                        <path d="M12 5v14" />
                    </svg>
                    <span>Catat Opname</span>
                </button>
            </div>

            @if($adjustments->isEmpty())
                <div class="p-10 text-center text-xs text-ink-secondary">
                    Belum ada riwayat penyesuaian stock opname.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-beige-200 bg-cream-100 text-ink-secondary font-semibold">
                            <tr>
                                <th class="pl-5 sm:pl-6 pr-3.5 py-3.5 whitespace-nowrap">Waktu</th>
                                <th class="px-3.5 py-3.5 whitespace-nowrap">Item Stok</th>
                                <th class="px-3.5 py-3.5 text-right whitespace-nowrap">Stok Sistem</th>
                                <th class="px-3.5 py-3.5 text-right whitespace-nowrap">Stok Fisik</th>
                                <th class="px-3.5 py-3.5 text-right whitespace-nowrap">Selisih</th>
                                <th class="px-3.5 py-3.5">Alasan Wajib</th>
                                <th class="pl-3.5 pr-5 sm:pr-6 py-3.5 whitespace-nowrap">Oleh</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-beige-200">
                            @foreach($adjustments as $adj)
                                @php
                                    $unit = $adj->stockItem?->unit ?? '';
                                    $dec = $unit === 'pcs' ? 0 : 1;
                                @endphp
                                <tr class="hover:bg-cream-100/60">
                                    <td class="pl-5 sm:pl-6 pr-3.5 py-3.5 text-ink-secondary tabular-nums whitespace-nowrap">
                                        {{ $adj->created_at?->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="px-3.5 py-3.5 font-semibold text-ink whitespace-nowrap">
                                        {{ $adj->stockItem?->name ?? 'Item terhapus' }}
                                    </td>
                                    <td class="px-3.5 py-3.5 text-right text-ink-secondary tabular-nums whitespace-nowrap">
                                        {{ number_format($adj->system_qty, $dec, ',', '.') }} {{ $unit }}
                                    </td>
                                    <td class="px-3.5 py-3.5 text-right font-semibold text-coffee-950 tabular-nums whitespace-nowrap">
                                        {{ number_format($adj->physical_qty, $dec, ',', '.') }} {{ $unit }}
                                    </td>
                                    <td class="px-3.5 py-3.5 text-right font-semibold tabular-nums whitespace-nowrap {{ $adj->diff_qty > 0 ? 'text-success' : ($adj->diff_qty < 0 ? 'text-danger' : 'text-ink-secondary') }}">
                                        {{ $adj->diff_qty > 0 ? '+' : '' }}{{ number_format($adj->diff_qty, $dec, ',', '.') }} {{ $unit }}
                                    </td>
                                    <td class="px-3.5 py-3.5 text-ink">
                                        {{ $adj->reason }}
                                    </td>
                                    <td class="pl-3.5 pr-5 sm:pr-6 py-3.5 text-ink-secondary whitespace-nowrap">
                                        {{ $adj->creator?->name ?? 'Sistem' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $adjustments->links('vendor.pagination.admin') }}
            @endif
        </div>

        {{-- Modal Catat Stock Opname --}}
        <div x-cloak x-show="createModal" role="dialog" aria-modal="true" aria-labelledby="create-opname-title"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60">
            <div class="bg-surface rounded-modal max-w-lg w-[92%] sm:w-full max-h-[90vh] overflow-y-auto p-6 sm:p-7 shadow-modal border border-beige-200 space-y-4" @click.away="createModal = false">
                <div class="flex items-center justify-between border-b border-beige-200 pb-3">
                    <h2 id="create-opname-title" class="font-heading text-lg font-semibold text-coffee-950">Catat Stock Opname</h2>
                    <button type="button" @click="createModal = false" aria-label="Tutup modal" class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full text-ink-secondary hover:bg-cream-100">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>

                <form action="{{ route('admin.opname.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_admin_opname_form" value="create">

                    <div>
                        <label for="opname_stock_item" class="block text-xs font-semibold text-coffee-950 mb-1.5">Pilih Item Stok <span class="text-danger">*</span></label>
                        <select id="opname_stock_item" name="stock_item_id" x-model="selectedId" @change="syncPhysicalFromSelected()" required
                                class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                            <option value="">-- Pilih Bahan / Kemasan / Produk Jadi --</option>
                            @foreach($stockItems as $si)
                                <option value="{{ $si->id }}">[{{ $si->type }}] {{ $si->name }} ({{ $si->unit }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div x-show="selectedItem()" class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-3.5 rounded-input bg-cream-100 border border-beige-200 text-xs tabular-nums">
                        <div>
                            <span class="block text-ink-secondary">Stok di Sistem</span>
                            <span class="font-semibold text-coffee-950" x-text="systemQty() + ' ' + (selectedItem()?.unit || '')"></span>
                        </div>
                        <div>
                            <span class="block text-ink-secondary">Perkiraan Selisih</span>
                            <span class="font-semibold"
                                  :class="diffQty() > 0 ? 'text-success' : (diffQty() < 0 ? 'text-danger' : 'text-ink-secondary')"
                                  x-text="(diffQty() > 0 ? '+' : '') + diffQty() + ' ' + (selectedItem()?.unit || '')"></span>
                        </div>
                    </div>

                    <div>
                        <label for="opname_physical_qty" class="block text-xs font-semibold text-coffee-950 mb-1.5">
                            Jumlah Stok Fisik Aktual (<span x-text="selectedItem()?.unit || 'satuan pakai'"></span>) <span class="text-danger">*</span>
                        </label>
                        <input id="opname_physical_qty" type="number" step="0.01" min="0" name="physical_qty" x-model="physicalQty" required
                               class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink tabular-nums border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                    </div>

                    <div>
                        <label for="opname_reason" class="block text-xs font-semibold text-coffee-950 mb-1.5">Alasan Penyesuaian <span class="text-danger">*</span></label>
                        <div class="flex flex-wrap gap-1.5 mb-2">
                            @foreach(['Selisih hitung fisik', 'Tumpah saat peracikan', 'Bahan rusak / kedaluwarsa'] as $preset)
                                <button type="button" @click="reasonText = '{{ $preset }}'" class="px-2.5 py-1 rounded-full bg-cream-100 border border-beige-200 text-[11px] text-coffee-950 hover:bg-beige-200">
                                    {{ $preset }}
                                </button>
                            @endforeach
                        </div>
                        <textarea id="opname_reason" name="reason" rows="2" x-model="reasonText" required
                                  placeholder="Jelaskan penyebab selisih stok fisik dengan sistem..."
                                  class="w-full px-3.5 py-2 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800"></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-beige-200">
                        <button type="button" @click="createModal = false" class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950">Batal</button>
                        <button type="submit" class="min-h-11 px-5 py-2 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950">Simpan Opname</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>
