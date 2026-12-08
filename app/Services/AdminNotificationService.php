<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\Refund;
use App\Models\StockItem;

class AdminNotificationService
{
    public function summary(): array
    {
        $items = collect();

        // 1. Stok habis & menipis (FR-D03, BR-06)
        $lowStockItems = StockItem::where('is_active', true)
            ->whereColumn('current_stock', '<=', 'min_stock')
            ->orderByRaw('(current_stock - min_stock) asc')
            ->get(['id', 'name', 'unit', 'current_stock', 'min_stock']);

        foreach ($lowStockItems->take(8) as $stock) {
            $isEmpty = $stock->current_stock <= 0;
            $dec = $stock->unit === 'pcs' ? 0 : 1;
            $qtyStr = number_format($stock->current_stock, $dec, ',', '.');
            $minStr = number_format($stock->min_stock, $dec, ',', '.');

            $items->push([
                'key' => "stock:{$stock->id}:" . ($isEmpty ? 'empty' : 'low') . ":{$stock->current_stock}",
                'type' => $isEmpty ? 'stock_empty' : 'stock_low',
                'severity' => $isEmpty ? 'danger' : 'warning',
                'badge' => $isEmpty ? 'Stok Habis' : 'Stok Menipis',
                'title' => $stock->name,
                'detail' => "Sisa {$qtyStr} {$stock->unit} (min {$minStr} {$stock->unit})",
                'url' => route('admin.stock_items', ['alert' => 'low', 'search' => $stock->name]),
            ]);
        }

        // 2. Pengajuan / refund tertunda (FR-D20, BR-18)
        $pendingRefunds = Refund::with('order:id,order_no,customer_name')
            ->whereIn('status', ['diajukan', 'disetujui'])
            ->latest('id')
            ->get(['id', 'order_id', 'amount', 'reason', 'status', 'updated_at']);

        foreach ($pendingRefunds->take(5) as $refund) {
            $orderNo = $refund->order?->order_no ?? "#{$refund->order_id}";
            $items->push([
                'key' => "refund:{$refund->id}:{$refund->status}",
                'type' => 'refund_pending',
                'severity' => 'danger',
                'badge' => $refund->status === 'diajukan' ? 'Pengajuan Refund' : 'Refund Disetujui',
                'title' => "Pesanan {$orderNo}",
                'detail' => 'Rp ' . number_format($refund->amount, 0, ',', '.') . ' · ' . $refund->reason,
                'url' => route('admin.orders', ['search' => $orderNo]),
            ]);
        }

        // 3. Produk racikan tanpa resep BoM (PRD 11.2)
        $missingRecipeProducts = Product::where('type', 'racikan')
            ->whereDoesntHave('recipes')
            ->orderBy('name')
            ->get(['id', 'name', 'updated_at']);

        foreach ($missingRecipeProducts->take(5) as $product) {
            $items->push([
                'key' => "recipe:{$product->id}",
                'type' => 'missing_recipe',
                'severity' => 'warning',
                'badge' => 'Resep BoM Kosong',
                'title' => $product->name,
                'detail' => 'Lengkapi bahan resep agar produk bisa diaktifkan.',
                'url' => route('admin.products.recipes', $product),
            ]);
        }

        // 4. Pesanan menunggu verifikasi melewati atau mendekati batas waktu (BR-10)
        $expiringThreshold = now()->addMinutes(5);
        $expiringOrders = Order::where('status', 'menunggu_verifikasi')
            ->whereNotNull('expired_at')
            ->where('expired_at', '<=', $expiringThreshold)
            ->orderBy('expired_at')
            ->get(['id', 'order_no', 'customer_name', 'total', 'expired_at']);

        foreach ($expiringOrders->take(5) as $order) {
            $isExpired = $order->expired_at && now()->greaterThan($order->expired_at);
            $items->push([
                'key' => "order_exp:{$order->id}:" . ($isExpired ? 'expired' : 'soon'),
                'type' => 'order_expiring',
                'severity' => $isExpired ? 'danger' : 'warning',
                'badge' => $isExpired ? 'Lewat Batas Bayar' : 'Hampir Kedaluwarsa',
                'title' => "{$order->order_no} · {$order->customer_name}",
                'detail' => 'Rp ' . number_format($order->total, 0, ',', '.') . ' · Menunggu verifikasi kasir',
                'url' => route('admin.orders', ['status' => 'menunggu_verifikasi', 'search' => $order->order_no]),
            ]);
        }

        // 5. Info aktivitas sensitif 24 jam terakhir (tidak dihitung ke badge merah)
        $recentLogs = ActivityLog::with('user:id,name')
            ->whereIn('action', ['void_order', 'stock_opname', 'process_refund'])
            ->where('created_at', '>=', now()->subDay())
            ->latest('id')
            ->limit(6)
            ->get(['id', 'user_id', 'action', 'meta', 'created_at']);

        $activityItems = $recentLogs->map(function (ActivityLog $log) {
            $meta = is_array($log->meta) ? $log->meta : [];
            $label = match ($log->action) {
                'void_order' => 'Void Pesanan ' . ($meta['order_no'] ?? ''),
                'stock_opname' => 'Stock Opname (selisih ' . ($meta['diff_qty'] ?? 0) . ')',
                'process_refund' => 'Refund ' . ($meta['order_no'] ?? '') . ' (' . ($meta['status'] ?? '') . ')',
                default => $log->action,
            };

            return [
                'id' => $log->id,
                'title' => trim($label),
                'actor' => $log->user?->name ?? 'Sistem',
                'time_human' => $log->created_at?->diffForHumans() ?? '',
                'url' => $log->action === 'stock_opname' ? route('admin.opname') : route('admin.orders'),
            ];
        })->values()->all();

        $actionCount = $lowStockItems->count()
            + $pendingRefunds->count()
            + $missingRecipeProducts->count()
            + $expiringOrders->count();

        $version = md5(json_encode([
            $actionCount,
            $items->pluck('key')->all(),
            $recentLogs->pluck('id')->all(),
        ]));

        return [
            'count' => $actionCount,
            'version' => $version,
            'items' => $items->values()->all(),
            'activity_items' => $activityItems,
        ];
    }
}
