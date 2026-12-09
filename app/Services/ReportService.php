<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Refund;
use App\Models\StockItem;
use App\Models\StockMovement;
use App\Models\StoreSetting;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReportService
{
    /**
     * Tentukan rentang tanggal periode laporan (Harian, Mingguan, Bulanan, Kustom).
     */
    public function resolvePeriod(?string $period, ?string $dateFrom = null, ?string $dateTo = null): array
    {
        $period = in_array($period, ['daily', 'weekly', 'monthly', 'custom'], true) ? $period : 'daily';
        $today = now();

        if ($period === 'daily') {
            $baseDate = $this->safeParseDate($dateFrom) ?? $today;
            $from = $baseDate->copy()->startOfDay();
            $to = $baseDate->copy()->endOfDay();
            $label = 'Harian (' . $from->translatedFormat('d M Y') . ')';
            $suffix = 'harian-' . $from->format('Y-m-d');
        } elseif ($period === 'weekly') {
            $end = ($this->safeParseDate($dateTo) ?? $today)->copy()->endOfDay();
            $start = $end->copy()->subDays(6)->startOfDay();
            $from = $start;
            $to = $end;
            $label = 'Mingguan (' . $from->translatedFormat('d M Y') . ' – ' . $to->translatedFormat('d M Y') . ')';
            $suffix = 'mingguan-' . $from->format('Y-m-d') . '-sd-' . $to->format('Y-m-d');
        } elseif ($period === 'monthly') {
            $base = $this->safeParseDate($dateFrom) ?? $today;
            $from = $base->copy()->startOfMonth()->startOfDay();
            $to = $base->copy()->endOfMonth()->endOfDay();
            $label = 'Bulanan (' . $from->translatedFormat('F Y') . ')';
            $suffix = 'bulanan-' . $from->format('Y-m');
        } else {
            $parsedFrom = $this->safeParseDate($dateFrom) ?? $today;
            $parsedTo = $this->safeParseDate($dateTo) ?? $parsedFrom;
            if ($parsedTo->lt($parsedFrom)) {
                [$parsedFrom, $parsedTo] = [$parsedTo, $parsedFrom];
            }
            $from = $parsedFrom->copy()->startOfDay();
            $to = $parsedTo->copy()->endOfDay();
            $label = 'Periode (' . $from->translatedFormat('d M Y') . ' – ' . $to->translatedFormat('d M Y') . ')';
            $suffix = 'kustom-' . $from->format('Y-m-d') . '-sd-' . $to->format('Y-m-d');
        }

        return [
            'period' => $period,
            'from' => $from,
            'to' => $to,
            'from_input' => $from->format('Y-m-d'),
            'to_input' => $to->format('Y-m-d'),
            'label' => $label,
            'filename_suffix' => $suffix,
        ];
    }

    private function safeParseDate(?string $value): ?Carbon
    {
        if (!$value) {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return null;
        }
    }

    public function storeProfile(): array
    {
        return [
            'name' => StoreSetting::get('store_name', 'JelangPulang'),
            'address' => StoreSetting::get('store_address', ''),
            'phone' => StoreSetting::get('store_phone', ''),
            'email' => StoreSetting::get('store_email', ''),
        ];
    }

    /**
     * FR-D14, FR-D15, FR-D16, FR-D20 & BR-14: Ringkasan & detail laporan penjualan.
     */
    public function salesData(Carbon $from, Carbon $to, string $method = 'all', string $channel = 'all'): array
    {
        $baseOrderQuery = Order::query()
            ->whereBetween('created_at', [$from, $to])
            ->whereIn('status', ['diproses', 'selesai']);

        if (in_array($method, ['qris', 'cash', 'pay_at_counter'], true)) {
            $baseOrderQuery->where('payment_method', $method);
        }

        if (in_array($channel, ['self_order', 'walk_in'], true)) {
            $baseOrderQuery->where('channel', $channel);
        }

        $ordersForSummary = (clone $baseOrderQuery)->get(['id', 'total', 'payment_method', 'channel']);

        $totalRevenue = (int) $ordersForSummary->sum('total');
        $totalOrders = $ordersForSummary->count();
        $avgOrder = $totalOrders > 0 ? (int) round($totalRevenue / $totalOrders) : 0;

        $cashPosTotal = (int) $ordersForSummary->where('payment_method', 'cash')->sum('total');
        $payCounterTotal = (int) $ordersForSummary->where('payment_method', 'pay_at_counter')->sum('total');
        $cashTotal = $cashPosTotal + $payCounterTotal;
        $qrisTotal = (int) $ordersForSummary->where('payment_method', 'qris')->sum('total');

        $selfOrderRevenue = (int) $ordersForSummary->where('channel', 'self_order')->sum('total');
        $selfOrderCount = $ordersForSummary->where('channel', 'self_order')->count();
        $walkInRevenue = (int) $ordersForSummary->where('channel', 'walk_in')->sum('total');
        $walkInCount = $ordersForSummary->where('channel', 'walk_in')->count();

        // Refund disetujui / selesai pada rentang periode & sesuai filter metode/kanal (FR-D20)
        $refundQuery = Refund::with('order:id,order_no,customer_name,status,payment_method,channel')
            ->whereIn('status', ['disetujui', 'selesai'])
            ->whereBetween('updated_at', [$from, $to]);

        if (in_array($method, ['qris', 'cash', 'pay_at_counter'], true)) {
            $refundQuery->whereHas('order', fn ($q) => $q->where('payment_method', $method));
        }

        if (in_array($channel, ['self_order', 'walk_in'], true)) {
            $refundQuery->whereHas('order', fn ($q) => $q->where('channel', $channel));
        }

        $refunds = $refundQuery->latest('id')->get();

        // Refund hanya memotong net_revenue jika order induknya masih masuk dalam omzet kotor (diproses/selesai), bukan yang sudah dibatalkan (dibatalkan sudah keluar dari total_revenue)
        $refundTotal = (int) $refunds
            ->filter(fn ($ref) => in_array($ref->order?->status, ['diproses', 'selesai'], true))
            ->sum('amount');

        // Daftar produk terlaris (FR-D16)
        $topProductsQuery = OrderItem::query()
            ->whereNull('order_items.parent_id')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereBetween('orders.created_at', [$from, $to])
            ->whereIn('orders.status', ['diproses', 'selesai']);

        if (in_array($method, ['qris', 'cash', 'pay_at_counter'], true)) {
            $topProductsQuery->where('orders.payment_method', $method);
        }

        if (in_array($channel, ['self_order', 'walk_in'], true)) {
            $topProductsQuery->where('orders.channel', $channel);
        }

        $topProducts = $topProductsQuery
            ->select(
                'order_items.product_name',
                DB::raw('SUM(order_items.qty) as total_qty'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->groupBy('order_items.product_name')
            ->orderByDesc('total_qty')
            ->orderByDesc('total_revenue')
            ->get();

        $detailQuery = (clone $baseOrderQuery)
            ->with([
                'items' => fn ($q) => $q->whereNull('parent_id')->with('addOns:id,parent_id,product_name'),
                'processor:id,name',
            ])
            ->latest('created_at')
            ->latest('id');

        return [
            'summary' => [
                'total_revenue' => $totalRevenue,
                'total_orders' => $totalOrders,
                'avg_order' => $avgOrder,
                'cash_total' => $cashTotal,
                'cash_pos_total' => $cashPosTotal,
                'pay_counter_total' => $payCounterTotal,
                'qris_total' => $qrisTotal,
                'self_order_count' => $selfOrderCount,
                'self_order_revenue' => $selfOrderRevenue,
                'walk_in_count' => $walkInCount,
                'walk_in_revenue' => $walkInRevenue,
                'refund_count' => $refunds->count(),
                'refund_total' => $refundTotal,
                'net_revenue' => $totalRevenue - $refundTotal,
            ],
            'top_products' => $topProducts,
            'refunds' => $refunds,
            'detail_query' => $detailQuery,
        ];
    }

    /**
     * FR-D18: Rekap periodik stok (Stok Awal + Masuk - Keluar = Stok Akhir).
     */
    public function stockPeriodicData(Carbon $from, Carbon $to, string $type = 'all'): Collection
    {
        $itemsQuery = StockItem::withTrashed()->orderBy('type')->orderBy('name');
        if (in_array($type, ['bahan', 'kemasan', 'jadi'], true)) {
            $itemsQuery->where('type', $type);
        }
        $items = $itemsQuery->get();

        // Saldo balance_after mutasi terakhir sebelum periode
        $openingBalances = StockMovement::where('occurred_at', '<', $from)
            ->orderByDesc('occurred_at')
            ->orderByDesc('id')
            ->get(['stock_item_id', 'balance_after'])
            ->unique('stock_item_id')
            ->pluck('balance_after', 'stock_item_id');

        // Agregat masuk/keluar selama periode
        $periodAgg = StockMovement::whereBetween('occurred_at', [$from, $to])
            ->selectRaw("
                stock_item_id,
                SUM(CASE WHEN direction = 'IN' THEN qty ELSE 0 END) as total_in,
                SUM(CASE WHEN direction = 'OUT' THEN qty ELSE 0 END) as total_out,
                SUM(CASE WHEN source_type = 'restock' AND direction = 'IN' THEN qty ELSE 0 END) as restock_in,
                SUM(CASE WHEN source_type = 'order' AND direction = 'OUT' THEN qty ELSE 0 END) as order_out,
                SUM(CASE WHEN source_type = 'void' AND direction = 'IN' THEN qty ELSE 0 END) as void_in,
                SUM(CASE WHEN source_type = 'adjustment' AND direction = 'IN' THEN qty ELSE 0 END) as adj_in,
                SUM(CASE WHEN source_type = 'adjustment' AND direction = 'OUT' THEN qty ELSE 0 END) as adj_out
            ")
            ->groupBy('stock_item_id')
            ->get()
            ->keyBy('stock_item_id');

        return $items->map(function (StockItem $item) use ($openingBalances, $periodAgg) {
            $opening = round((float) ($openingBalances[$item->id] ?? 0), 2);
            $agg = $periodAgg->get($item->id);
            $in = round((float) ($agg->total_in ?? 0), 2);
            $out = round((float) ($agg->total_out ?? 0), 2);
            $closing = round($opening + $in - $out, 2);

            return (object) [
                'id' => $item->id,
                'name' => $item->name,
                'type' => $item->type,
                'unit' => $item->unit,
                'opening_stock' => $opening,
                'total_in' => $in,
                'total_out' => $out,
                'closing_stock' => $closing,
                'current_stock' => round((float) $item->current_stock, 2),
                'min_stock' => round((float) $item->min_stock, 2),
                'restock_in' => round((float) ($agg->restock_in ?? 0), 2),
                'order_out' => round((float) ($agg->order_out ?? 0), 2),
                'void_in' => round((float) ($agg->void_in ?? 0), 2),
                'net_adjustment' => round((float) ($agg->adj_in ?? 0) - (float) ($agg->adj_out ?? 0), 2),
            ];
        });
    }

    public function paginateCollection(Collection $items, int $perPage, string $pageName = 'page'): LengthAwarePaginator
    {
        $page = LengthAwarePaginator::resolveCurrentPage($pageName);
        $slice = $items->forPage($page, $perPage)->values();

        return (new LengthAwarePaginator($slice, $items->count(), $perPage, $page, [
            'path' => LengthAwarePaginator::resolveCurrentPath(),
            'pageName' => $pageName,
        ]))->withQueryString();
    }
}
