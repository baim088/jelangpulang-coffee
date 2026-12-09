<x-admin-layout>
    <x-slot:title>Pesanan &amp; Refund - Admin JelangPulang</x-slot:title>

    <div x-data="{
            detailModal: false,
            voidModal: false,
            refundModal: false,
            detailOrder: null,
            voidAction: '',
            voidOrderNo: '',
            voidStockDeducted: false,
            voidMaxTotal: 0,
            voidReason: '',
            voidStockAction: 'void',
            voidCreateRefund: false,
            voidRefundAmount: 0,
            voidRefundMethod: 'tunai',
            refundAction: '',
            refundOrderNo: '',
            refundMaxTotal: 0,
            refundAmount: 0,
            refundMethod: 'tunai',
            refundStatus: 'selesai',
            refundReason: '',
            activeMenu: null,
            menuStyle: {},

            toggleMenu(id, el) {
                if (this.activeMenu === id) {
                    this.activeMenu = null;
                    return;
                }
                const rect = el.getBoundingClientRect();
                const flipUp = (window.innerHeight - rect.bottom) < 190 && rect.top > 190;
                const rightOffset = Math.max(8, window.innerWidth - rect.right);
                this.menuStyle = flipUp
                    ? { bottom: (window.innerHeight - rect.top + 6) + 'px', right: rightOffset + 'px' }
                    : { top: (rect.bottom + 6) + 'px', right: rightOffset + 'px' };
                this.activeMenu = id;
            },

            closeMenu() {
                this.activeMenu = null;
            },

            openDetail(order) {
                this.detailOrder = order;
                this.detailModal = true;
            },

            openVoid(actionUrl, order) {
                this.voidAction = actionUrl;
                this.voidOrderNo = order.order_no;
                this.voidStockDeducted = !!order.stock_deducted;
                this.voidMaxTotal = order.total || 0;
                this.voidReason = '';
                this.voidStockAction = order.stock_deducted ? 'void' : 'none';
                this.voidCreateRefund = !!order.stock_deducted;
                this.voidRefundAmount = order.total || 0;
                this.voidRefundMethod = order.payment_method === 'qris' ? 'transfer' : 'tunai';
                this.voidModal = true;
            },

            openRefund(actionUrl, order) {
                this.refundAction = actionUrl;
                this.refundOrderNo = order.order_no;
                this.refundMaxTotal = order.total || 0;
                this.refundAmount = order.refund?.amount || order.total || 0;
                this.refundMethod = order.refund?.method || (order.payment_method === 'qris' ? 'transfer' : 'tunai');
                this.refundStatus = order.refund?.status === 'diajukan' ? 'selesai' : (order.refund?.status || 'selesai');
                this.refundReason = order.refund?.reason || order.cancel_reason || '';
                this.refundModal = true;
            },

            formatRupiah(n) {
                return new Intl.NumberFormat('id-ID').format(Math.round(n || 0));
            }
         }"
         @keydown.escape.window="detailModal = false; voidModal = false; refundModal = false; closeMenu()"
         @scroll.window="closeMenu()"
         @resize.window="closeMenu()"
         class="flex flex-col gap-6">

        <div>
            <h1 class="font-heading text-2xl sm:text-3xl font-bold text-coffee-950 tracking-tight">Pesanan, Void &amp; Refund</h1>
            <p class="text-sm text-ink-secondary mt-1">
                Pantau transaksi kedai, eksekusi pembatalan/void pesanan terbayar dengan kendali stok, dan catat proses refund manual.
            </p>
        </div>

        @if($errors->any())
            <div role="alert" class="p-4 rounded-card bg-danger text-surface text-xs space-y-1">
                <p class="font-semibold text-sm">Aksi pesanan belum valid</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-surface rounded-card border border-beige-200 shadow-card p-4 sm:p-5 flex flex-col gap-3.5">
            <div data-live-results="tabs" class="flex flex-wrap items-center gap-2">
                @foreach([
                    'all' => 'Semua (' . $counts['all'] . ')',
                    'menunggu_verifikasi' => 'Menunggu Verifikasi (' . $counts['menunggu_verifikasi'] . ')',
                    'diproses' => 'Diproses (' . $counts['diproses'] . ')',
                    'selesai' => 'Selesai (' . $counts['selesai'] . ')',
                    'dibatalkan' => 'Dibatalkan (' . $counts['dibatalkan'] . ')',
                ] as $key => $label)
                    <a href="{{ route('admin.orders', ['status' => $key, 'method' => $method, 'search' => $search]) }}"
                       class="min-h-11 inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold transition-colors tabular-nums {{ $status === $key ? 'bg-coffee-800 text-surface' : 'bg-cream-100 text-ink-secondary hover:bg-beige-200 hover:text-coffee-950' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form action="{{ route('admin.orders') }}" method="GET" data-live-search class="grid grid-cols-1 sm:grid-cols-12 gap-3 pt-3.5 border-t border-beige-200 items-center">
                <input type="hidden" name="status" value="{{ $status }}">

                <div class="sm:col-span-6 relative flex items-center">
                    <label for="admin-orders-search" class="sr-only">Cari nomor pesanan atau nama pelanggan</label>
                    <svg class="w-4 h-4 absolute left-3.5 text-ink-secondary pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                    <input id="admin-orders-search" type="text" name="search" value="{{ $search }}"
                           placeholder="Cari nomor pesanan (JP-...) atau nama pelanggan..."
                           class="w-full min-h-11 pl-10 pr-4 py-2.5 rounded-input bg-surface text-sm text-ink placeholder:text-ink-secondary border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                </div>

                <div class="sm:col-span-3">
                    <label for="admin-orders-method" class="sr-only">Metode pembayaran</label>
                    <select id="admin-orders-method" name="method"
                            class="w-full min-h-11 px-3 py-2.5 rounded-input bg-surface text-xs text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        <option value="all" {{ $method === 'all' ? 'selected' : '' }}>Semua Metode</option>
                        <option value="qris" {{ $method === 'qris' ? 'selected' : '' }}>QRIS</option>
                        <option value="cash" {{ $method === 'cash' ? 'selected' : '' }}>Tunai POS</option>
                        <option value="pay_at_counter" {{ $method === 'pay_at_counter' ? 'selected' : '' }}>Bayar di Kasir</option>
                    </select>
                </div>

                <div class="sm:col-span-3 flex items-center gap-2">
                    <button type="submit" class="flex-1 min-h-11 px-4 py-2.5 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950 transition-colors">
                        Terapkan
                    </button>
                    <span data-live-results="reset" class="contents">
                        @if($search !== '' || $status !== 'all' || $method !== 'all')
                            <a href="{{ route('admin.orders') }}" class="min-h-11 px-4 py-2.5 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950 hover:bg-beige-200 inline-flex items-center">
                                Reset
                            </a>
                        @endif
                    </span>
                </div>
            </form>
        </div>

        <div data-live-results="results" class="bg-surface rounded-card border border-beige-200 shadow-card overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-beige-200 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <h2 class="text-sm font-semibold text-coffee-950">Daftar Pesanan</h2>
                    <span class="px-2 py-0.5 rounded-full bg-cream-100 border border-beige-200 text-[11px] font-medium text-ink-secondary tabular-nums">
                        {{ $orders->total() }} pesanan
                    </span>
                </div>
            </div>

            @if($orders->isEmpty())
                <div class="p-10 text-center text-xs text-ink-secondary">
                    Tidak ada pesanan yang sesuai dengan filter saat ini.
                </div>
            @else
                <div class="overflow-x-auto" @scroll="closeMenu()">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-beige-200 bg-cream-100 text-ink-secondary font-semibold">
                            <tr>
                                <th class="pl-5 sm:pl-6 pr-3.5 py-3.5 whitespace-nowrap">No. Pesanan</th>
                                <th class="px-3.5 py-3.5 whitespace-nowrap">Pelanggan &amp; Kanal</th>
                                <th class="px-3.5 py-3.5 whitespace-nowrap">Metode</th>
                                <th class="px-3.5 py-3.5 text-right whitespace-nowrap">Total</th>
                                <th class="px-3.5 py-3.5 text-center whitespace-nowrap">Status</th>
                                <th class="px-3.5 py-3.5 text-center whitespace-nowrap">Refund</th>
                                <th class="pl-3.5 pr-5 sm:pr-6 py-3.5 text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-beige-200">
                            @foreach($orders as $order)
                                @php
                                    $statusBadge = match ($order->status) {
                                        'menunggu_verifikasi' => ['Menunggu Verifikasi', 'bg-warning text-ink'],
                                        'diproses' => ['Diproses', 'bg-info text-surface'],
                                        'selesai' => ['Selesai', 'bg-success text-surface'],
                                        'dibatalkan' => ['Dibatalkan', 'bg-danger text-surface'],
                                        default => [$order->status, 'bg-cream-100 text-ink'],
                                    };
                                    $methodLabel = match ($order->payment_method) {
                                        'qris' => 'QRIS',
                                        'cash' => 'Tunai POS',
                                        'pay_at_counter' => 'Bayar di Kasir',
                                        default => $order->payment_method,
                                    };
                                    $stockDeducted = in_array($order->status, ['diproses', 'selesai'], true);
                                    $payload = [
                                        'order_no' => $order->order_no,
                                        'customer_name' => $order->customer_name,
                                        'table_no' => $order->tableLabel(),
                                        'channel' => $order->channel === 'walk_in' ? 'POS Walk-in' : 'Self-Order',
                                        'payment_method' => $order->payment_method,
                                        'method_label' => $methodLabel,
                                        'status_label' => $statusBadge[0],
                                        'total' => $order->total,
                                        'cancel_reason' => $order->cancel_reason,
                                        'stock_deducted' => $stockDeducted,
                                        'created_at' => $order->created_at?->format('d M Y, H:i'),
                                        'items' => $order->items->whereNull('parent_id')->map(fn ($it) => [
                                            'name' => $it->product_name,
                                            'variant' => $it->variant,
                                            'qty' => $it->qty,
                                            'subtotal' => $it->subtotal,
                                            'addons' => $it->addOns->pluck('product_name')->all(),
                                        ])->values()->all(),
                                        'refund' => $order->refund ? [
                                            'amount' => $order->refund->amount,
                                            'method' => $order->refund->method,
                                            'status' => $order->refund->status,
                                            'reason' => $order->refund->reason,
                                            'stok_action' => $order->refund->stok_action,
                                        ] : null,
                                    ];
                                @endphp
                                <tr class="hover:bg-cream-100/60">
                                    <td class="pl-5 sm:pl-6 pr-3.5 py-3.5 whitespace-nowrap">
                                        <span class="font-semibold text-coffee-950 tabular-nums block">{{ $order->order_no }}</span>
                                        <span class="text-[11px] text-ink-secondary tabular-nums">{{ $order->created_at?->format('d/m/Y H:i') }}</span>
                                    </td>
                                    <td class="px-3.5 py-3.5 whitespace-nowrap">
                                        <span class="font-semibold text-ink block">{{ $order->customer_name }}</span>
                                        <span class="text-[11px] text-ink-secondary">{{ $order->channel === 'walk_in' ? 'POS Walk-in' : 'Self-Order' }} &middot; {{ $order->tableLabel() }}</span>
                                    </td>
                                    <td class="px-3.5 py-3.5 text-ink whitespace-nowrap">
                                        {{ $methodLabel }}
                                    </td>
                                    <td class="px-3.5 py-3.5 text-right font-semibold text-coffee-950 tabular-nums whitespace-nowrap">
                                        Rp {{ number_format($order->total, 0, ',', '.') }}
                                    </td>
                                    <td class="px-3.5 py-3.5 text-center whitespace-nowrap">
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $statusBadge[1] }}">
                                            {{ $statusBadge[0] }}
                                        </span>
                                    </td>
                                    <td class="px-3.5 py-3.5 text-center whitespace-nowrap">
                                        @if($order->refund)
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold capitalize {{ $order->refund->status === 'selesai' ? 'bg-success text-surface' : ($order->refund->status === 'ditolak' ? 'bg-danger text-surface' : 'bg-warning text-ink') }}">
                                                {{ $order->refund->status }} (Rp {{ number_format($order->refund->amount, 0, ',', '.') }})
                                            </span>
                                        @else
                                            <span class="text-ink-secondary">-</span>
                                        @endif
                                    </td>
                                    <td class="pl-3.5 pr-5 sm:pr-6 py-3.5 text-right whitespace-nowrap">
                                        <div class="inline-block text-left"
                                             @click.outside="if (activeMenu === {{ $order->id }}) closeMenu()">
                                            <button type="button"
                                                    @click="toggleMenu({{ $order->id }}, $event.currentTarget)"
                                                    :aria-expanded="(activeMenu === {{ $order->id }}).toString()"
                                                    aria-haspopup="true"
                                                    aria-label="Aksi pesanan {{ $order->order_no }}"
                                                    class="w-11 h-11 rounded-input bg-cream-100 border border-beige-200 text-coffee-950 hover:bg-beige-200 inline-flex items-center justify-center transition-colors">
                                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <circle cx="12" cy="5" r="1" />
                                                    <circle cx="12" cy="12" r="1" />
                                                    <circle cx="12" cy="19" r="1" />
                                                </svg>
                                            </button>

                                            <div x-show="activeMenu === {{ $order->id }}"
                                                 x-cloak
                                                 x-transition.opacity.duration.100ms
                                                 :style="menuStyle"
                                                 role="menu"
                                                 class="fixed z-50 w-48 rounded-card bg-surface border border-beige-200 shadow-lg py-1 text-left text-xs">
                                                <button type="button"
                                                        role="menuitem"
                                                        @click="closeMenu(); openDetail({{ \Illuminate\Support\Js::encode($payload) }})"
                                                        class="w-full min-h-11 px-3.5 py-2 text-left text-coffee-950 hover:bg-cream-100 transition-colors font-medium flex items-center gap-2">
                                                    Detail Pesanan
                                                </button>
                                                <button type="button"
                                                        role="menuitem"
                                                        @click="closeMenu(); openRefund('{{ route('admin.orders.refund', $order) }}', {{ \Illuminate\Support\Js::encode($payload) }})"
                                                        class="w-full min-h-11 px-3.5 py-2 text-left text-coffee-950 hover:bg-cream-100 transition-colors font-medium flex items-center gap-2">
                                                    {{ $order->refund ? 'Perbarui Refund' : 'Catat Refund' }}
                                                </button>
                                                @if(!$order->isDibatalkan())
                                                    <div class="my-1 border-t border-beige-200"></div>
                                                    <button type="button"
                                                            role="menuitem"
                                                            @click="closeMenu(); openVoid('{{ route('admin.orders.void', $order) }}', {{ \Illuminate\Support\Js::encode($payload) }})"
                                                            class="w-full min-h-11 px-3.5 py-2 text-left text-danger hover:bg-cream-100 transition-colors font-semibold flex items-center gap-2">
                                                        Batalkan / Void
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $orders->links('vendor.pagination.admin') }}
            @endif
        </div>

        {{-- Modal Detail Pesanan --}}
        <div x-cloak x-show="detailModal" role="dialog" aria-modal="true" aria-labelledby="detail-order-title"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60">
            <div class="bg-surface rounded-modal max-w-lg w-[92%] sm:w-full p-6 sm:p-7 shadow-modal border border-beige-200 space-y-4 max-h-[90vh] overflow-y-auto" @click.away="detailModal = false">
                <div class="flex items-center justify-between border-b border-beige-200 pb-3">
                    <div>
                        <h2 id="detail-order-title" class="font-heading text-lg font-semibold text-coffee-950" x-text="'Detail ' + (detailOrder?.order_no || '')"></h2>
                        <p class="text-xs text-ink-secondary mt-0.5" x-text="(detailOrder?.customer_name || '') + ' · ' + (detailOrder?.channel || '') + ' (' + (detailOrder?.table_no || '') + ')'"></p>
                    </div>
                    <button type="button" @click="detailModal = false" aria-label="Tutup modal" class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full text-ink-secondary hover:bg-cream-100">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>

                <div class="divide-y divide-beige-200 border border-beige-200 rounded-card text-xs">
                    <template x-for="(it, idx) in (detailOrder?.items || [])" :key="idx">
                        <div class="p-3 flex items-start justify-between gap-3">
                            <div>
                                <div class="font-semibold text-ink">
                                    <span x-text="it.qty + 'x ' + it.name"></span>
                                    <span x-show="it.variant && it.variant !== 'all'" class="uppercase text-[11px] text-ink-secondary" x-text="'(' + it.variant + ')'"></span>
                                </div>
                                <div x-show="it.addons && it.addons.length > 0" class="text-[11px] text-ink-secondary mt-0.5" x-text="'+ ' + it.addons.join(', ')"></div>
                            </div>
                            <span class="font-semibold text-coffee-950 tabular-nums" x-text="'Rp ' + formatRupiah(it.subtotal)"></span>
                        </div>
                    </template>
                </div>

                <div x-show="detailOrder?.cancel_reason" class="p-3 rounded-input bg-danger/10 border border-danger/25 text-xs text-danger">
                    <strong class="block">Alasan Pembatalan:</strong>
                    <span x-text="detailOrder?.cancel_reason"></span>
                </div>

                <div x-show="detailOrder?.refund" class="p-3 rounded-input bg-cream-100 border border-beige-200 text-xs space-y-1">
                    <div class="font-semibold text-coffee-950">
                        Refund (<span class="uppercase" x-text="detailOrder?.refund?.status"></span>) — Rp <span x-text="formatRupiah(detailOrder?.refund?.amount)"></span> (<span x-text="detailOrder?.refund?.method"></span>)
                    </div>
                    <p class="text-ink-secondary" x-text="detailOrder?.refund?.reason"></p>
                </div>

                <div class="flex items-center justify-between pt-2 border-t border-beige-200 text-xs">
                    <span class="text-ink-secondary" x-text="(detailOrder?.method_label || '') + ' · ' + (detailOrder?.status_label || '')"></span>
                    <span class="font-heading text-base font-bold text-coffee-950 tabular-nums" x-text="'Total: Rp ' + formatRupiah(detailOrder?.total)"></span>
                </div>
            </div>
        </div>

        {{-- Modal Void / Batalkan Pesanan (BR-07) --}}
        <div x-cloak x-show="voidModal" role="dialog" aria-modal="true" aria-labelledby="void-order-title"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60">
            <div class="bg-surface rounded-modal max-w-md w-[92%] sm:w-full max-h-[90vh] overflow-y-auto p-6 sm:p-7 shadow-modal border border-beige-200 space-y-4" @click.away="voidModal = false">
                <div class="flex items-center justify-between border-b border-beige-200 pb-3">
                    <div>
                        <h2 id="void-order-title" class="font-heading text-lg font-semibold text-coffee-950">Batalkan / Void Pesanan</h2>
                        <p class="text-xs text-ink-secondary mt-0.5" x-text="voidOrderNo"></p>
                    </div>
                    <button type="button" @click="voidModal = false" aria-label="Tutup modal" class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full text-ink-secondary hover:bg-cream-100">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>

                <form :action="voidAction" method="POST" class="space-y-4">
                    @csrf

                    <div x-show="voidStockDeducted" class="p-3.5 rounded-input bg-cream-100 border border-beige-200 space-y-2 text-xs">
                        <span class="block font-semibold text-coffee-950">Perlakuan Stok Bahan (BR-07)</span>
                        <label class="flex items-start gap-2 min-h-9">
                            <input type="radio" name="stock_action" value="void" x-model="voidStockAction" class="mt-0.5 text-coffee-800 focus:ring-coffee-800">
                            <span><strong>Kembalikan ke stok (IN Void)</strong> — minuman belum terlanjur diracik.</span>
                        </label>
                        <label class="flex items-start gap-2 min-h-9">
                            <input type="radio" name="stock_action" value="waste" x-model="voidStockAction" class="mt-0.5 text-coffee-800 focus:ring-coffee-800">
                            <span><strong>Anggap terbuang (Waste)</strong> — bahan sudah terpakai dan tidak kembali ke stok.</span>
                        </label>
                    </div>

                    <div>
                        <label for="void_reason" class="block text-xs font-semibold text-coffee-950 mb-1.5">Alasan Pembatalan / Void <span class="text-danger">*</span></label>
                        <textarea id="void_reason" name="cancel_reason" rows="2" x-model="voidReason" required
                                  placeholder="Contoh: Pesanan salah racik / pelanggan membatalkan pesanan..."
                                  class="w-full px-3.5 py-2 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800"></textarea>
                    </div>

                    <div x-show="voidStockDeducted" class="space-y-3 pt-2 border-t border-beige-200">
                        <label class="inline-flex items-center gap-2 text-xs font-semibold text-coffee-950 min-h-9">
                            <input type="checkbox" name="create_refund" value="1" x-model="voidCreateRefund" class="w-4 h-4 rounded border-beige-300 text-coffee-800 focus:ring-coffee-800">
                            <span>Sekaligus catat pengembalian dana (Refund)</span>
                        </label>

                        <div x-show="voidCreateRefund" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="void_refund_amount" class="block text-[11px] font-semibold text-coffee-950 mb-1">Nominal Refund (Rp)</label>
                                <input id="void_refund_amount" type="number" min="1" :max="voidMaxTotal" name="refund_amount" x-model="voidRefundAmount"
                                       class="w-full min-h-11 px-3 py-2 rounded-input bg-surface text-xs text-ink tabular-nums border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                            </div>
                            <div>
                                <label for="void_refund_method" class="block text-[11px] font-semibold text-coffee-950 mb-1">Metode Pengembalian</label>
                                <select id="void_refund_method" name="refund_method" x-model="voidRefundMethod"
                                        class="w-full min-h-11 px-3 py-2 rounded-input bg-surface text-xs text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                                    <option value="tunai">Tunai</option>
                                    <option value="transfer">Transfer / ShopeePay</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-beige-200">
                        <button type="button" @click="voidModal = false" class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950">Batal</button>
                        <button type="submit" class="min-h-11 px-5 py-2 rounded-full bg-danger text-surface text-xs font-semibold hover:opacity-90">Konfirmasi Void</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Catat / Proses Refund (FR-D20) --}}
        <div x-cloak x-show="refundModal" role="dialog" aria-modal="true" aria-labelledby="refund-order-title"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-coffee-950/60">
            <div class="bg-surface rounded-modal max-w-md w-[92%] sm:w-full max-h-[90vh] overflow-y-auto p-6 sm:p-7 shadow-modal border border-beige-200 space-y-4" @click.away="refundModal = false">
                <div class="flex items-center justify-between border-b border-beige-200 pb-3">
                    <div>
                        <h2 id="refund-order-title" class="font-heading text-lg font-semibold text-coffee-950">Pencatatan Refund</h2>
                        <p class="text-xs text-ink-secondary mt-0.5" x-text="refundOrderNo + ' · Maks. Rp ' + formatRupiah(refundMaxTotal)"></p>
                    </div>
                    <button type="button" @click="refundModal = false" aria-label="Tutup modal" class="min-h-11 min-w-11 inline-flex items-center justify-center rounded-full text-ink-secondary hover:bg-cream-100">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>

                <form :action="refundAction" method="POST" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="refund_amount" class="block text-xs font-semibold text-coffee-950 mb-1.5">Nominal Refund (Rp) <span class="text-danger">*</span></label>
                            <input id="refund_amount" type="number" min="1" :max="refundMaxTotal" name="amount" x-model="refundAmount" required
                                   class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink tabular-nums border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                        </div>

                        <div>
                            <label for="refund_method" class="block text-xs font-semibold text-coffee-950 mb-1.5">Metode <span class="text-danger">*</span></label>
                            <select id="refund_method" name="method" x-model="refundMethod" required
                                    class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                                <option value="tunai">Tunai</option>
                                <option value="transfer">Transfer / ShopeePay</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="refund_status" class="block text-xs font-semibold text-coffee-950 mb-1.5">Status Persetujuan Refund <span class="text-danger">*</span></label>
                        <select id="refund_status" name="status" x-model="refundStatus" required
                                class="w-full min-h-11 px-3.5 py-2.5 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800">
                            <option value="disetujui">Disetujui</option>
                            <option value="selesai">Selesai (Dana Sudah Ditransfer / Diserahkan)</option>
                            <option value="ditolak">Ditolak</option>
                        </select>
                    </div>

                    <div>
                        <label for="refund_reason" class="block text-xs font-semibold text-coffee-950 mb-1.5">Alasan Refund <span class="text-danger">*</span></label>
                        <textarea id="refund_reason" name="reason" rows="2" x-model="refundReason" required
                                  placeholder="Jelaskan alasan pengembalian dana..."
                                  class="w-full px-3.5 py-2 rounded-input bg-surface text-sm text-ink border border-beige-300 focus:outline-none focus:ring-2 focus:ring-coffee-800"></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-beige-200">
                        <button type="button" @click="refundModal = false" class="min-h-11 px-4 py-2 rounded-full bg-cream-100 border border-beige-200 text-xs font-semibold text-coffee-950">Batal</button>
                        <button type="submit" class="min-h-11 px-5 py-2 rounded-full bg-coffee-800 text-surface text-xs font-semibold hover:bg-coffee-950">Simpan Refund</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>
