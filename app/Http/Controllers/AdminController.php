<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\StockItem;
use App\Models\StoreSetting;
use App\Models\User;
use App\Services\AdminNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    /**
     * FR-D01 s/d FR-D03: Dashboard ringkasan pemilik/admin.
     */
    public function dashboard()
    {
        $todayStart = now()->startOfDay();

        $todayPaidOrders = Order::where('created_at', '>=', $todayStart)
            ->whereIn('status', ['diproses', 'selesai'])
            ->get(['total', 'payment_method']);

        $todayRevenue = $todayPaidOrders->sum('total');
        $todayTransactions = $todayPaidOrders->count();
        $todayCash = $todayPaidOrders->whereIn('payment_method', ['cash', 'pay_at_counter'])->sum('total');
        $todayQris = $todayPaidOrders->where('payment_method', 'qris')->sum('total');

        $activeOrdersCount = Order::whereIn('status', ['menunggu_verifikasi', 'diproses'])->count();

        $lowStockItems = StockItem::where('is_active', true)
            ->whereColumn('current_stock', '<=', 'min_stock')
            ->orderByRaw('(current_stock - min_stock) asc')
            ->paginate(10, ['*'], 'stock_page')
            ->withQueryString();

        // Tren omzet 7 hari terakhir (termasuk hari ini)
        $sevenDaysAgo = now()->subDays(6)->startOfDay();
        $recentOrders = Order::where('created_at', '>=', $sevenDaysAgo)
            ->whereIn('status', ['diproses', 'selesai'])
            ->get(['total', 'created_at']);

        $groupedByDate = $recentOrders->groupBy(fn ($order) => $order->created_at->format('Y-m-d'));
        $dailyTrend = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $key = $date->format('Y-m-d');
            $dayOrders = $groupedByDate->get($key, collect());
            $dailyTrend[] = [
                'label' => $date->isoFormat('ddd'),
                'date_label' => $date->format('d/m'),
                'revenue' => (int) $dayOrders->sum('total'),
                'count' => $dayOrders->count(),
            ];
        }
        $maxTrendRevenue = max(1, collect($dailyTrend)->max('revenue'));

        // 5 produk terlaris bulan ini
        $monthStart = now()->startOfMonth();
        $topProducts = OrderItem::query()
            ->whereNull('order_items.parent_id')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.created_at', '>=', $monthStart)
            ->whereIn('orders.status', ['diproses', 'selesai'])
            ->select(
                'order_items.product_name',
                DB::raw('SUM(order_items.qty) as total_qty'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->groupBy('order_items.product_name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'todayRevenue',
            'todayTransactions',
            'todayCash',
            'todayQris',
            'activeOrdersCount',
            'lowStockItems',
            'dailyTrend',
            'maxTrendRevenue',
            'topProducts'
        ));
    }

    /**
     * FR-D06: Halaman pengaturan profil toko, jam operasional, timeout bayar, & QRIS.
     */
    public function settings()
    {
        $settings = [
            'store_name' => StoreSetting::get('store_name', 'JelangPulang'),
            'store_tagline' => StoreSetting::get('store_tagline', 'Satu gelas sebelum arah pulang'),
            'store_description' => StoreSetting::get('store_description', ''),
            'store_address' => StoreSetting::get('store_address', ''),
            'store_phone' => StoreSetting::get('store_phone', ''),
            'store_email' => StoreSetting::get('store_email', ''),
            'store_hours' => StoreSetting::get('store_hours', '15:00 - 22:00 WIB'),
            'payment_timeout_minutes' => StoreSetting::get('payment_timeout_minutes', '30'),
            'qris_image' => StoreSetting::get('qris_image', '/images/qris-jelangpulang.webp'),
        ];

        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:100'],
            'store_tagline' => ['required', 'string', 'max:150'],
            'store_description' => ['nullable', 'string', 'max:500'],
            'store_address' => ['required', 'string', 'max:255'],
            'store_phone' => ['required', 'string', 'max:30'],
            'store_email' => ['required', 'email', 'max:100'],
            'store_hours' => ['required', 'string', 'max:60'],
            'payment_timeout_minutes' => ['required', 'integer', 'min:5', 'max:180'],
            'qris_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'store_name.required' => 'Nama toko wajib diisi.',
            'store_tagline.required' => 'Tagline toko wajib diisi.',
            'store_address.required' => 'Alamat toko wajib diisi.',
            'store_phone.required' => 'Nomor telepon/WhatsApp toko wajib diisi.',
            'store_email.required' => 'Email toko wajib diisi.',
            'store_email.email' => 'Format email toko tidak valid.',
            'store_hours.required' => 'Jam operasional wajib diisi.',
            'payment_timeout_minutes.required' => 'Batas waktu pembayaran wajib diisi.',
            'payment_timeout_minutes.min' => 'Batas waktu pembayaran minimal 5 menit.',
            'qris_image.image' => 'File QRIS harus berupa gambar.',
            'qris_image.max' => 'Ukuran gambar QRIS maksimal 2 MB.',
        ]);

        foreach ([
            'store_name',
            'store_tagline',
            'store_description',
            'store_address',
            'store_phone',
            'store_email',
            'store_hours',
            'payment_timeout_minutes',
        ] as $key) {
            StoreSetting::set($key, (string) ($validated[$key] ?? ''));
        }

        if ($request->hasFile('qris_image')) {
            $oldQris = StoreSetting::get('qris_image');
            $path = $request->file('qris_image')->store('qris', 'public');
            StoreSetting::set('qris_image', '/storage/' . $path);

            if ($oldQris && str_starts_with($oldQris, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $oldQris));
            }
        }

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update_store_settings',
            'subject_type' => StoreSetting::class,
            'subject_id' => null,
            'meta' => ['has_new_qris' => $request->hasFile('qris_image')],
        ]);

        return redirect()->route('admin.settings')->with('success', 'Pengaturan toko berhasil disimpan.');
    }

    /**
     * FR-D07: Manajemen akun pengguna (Admin, Kasir, User).
     */
    public function users(Request $request)
    {
        $role = $request->query('role', 'all');
        $search = trim((string) $request->query('search', ''));

        $query = User::query()->latest();

        if (in_array($role, ['admin', 'kasir', 'user'], true)) {
            $query->where('role', $role);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(10)->withQueryString();

        $roleCounts = User::selectRaw('role, COUNT(*) as cnt')->groupBy('role')->pluck('cnt', 'role');
        $counts = [
            'all' => (int) $roleCounts->sum(),
            'admin' => (int) ($roleCounts['admin'] ?? 0),
            'kasir' => (int) ($roleCounts['kasir'] ?? 0),
            'user' => (int) ($roleCounts['user'] ?? 0),
        ];

        return view('admin.users', compact('users', 'role', 'search', 'counts'));
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20', 'unique:users,phone'],
            'role' => ['required', Rule::in(['admin', 'kasir', 'user'])],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar pada akun lain.',
            'role.in' => 'Peran pengguna tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $newUser = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'],
            'is_active' => true,
            'password' => Hash::make($validated['password']),
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'create_user',
            'subject_type' => User::class,
            'subject_id' => $newUser->id,
            'meta' => ['role' => $newUser->role],
        ]);

        return redirect()->route('admin.users')->with('success', "Akun {$newUser->name} ({$newUser->role}) berhasil dibuat.");
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20', Rule::unique('users', 'phone')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'kasir', 'user'])],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'role.in' => 'Peran pengguna tidak valid.',
        ]);

        if ($user->id === auth()->id() && $validated['role'] !== 'admin') {
            return back()->with('error', 'Anda tidak dapat menurunkan peran akun Admin Anda sendiri.');
        }

        $oldRole = $user->role;
        $user->update($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update_user',
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'meta' => ['old_role' => $oldRole, 'new_role' => $user->role],
        ]);

        return redirect()->route('admin.users')->with('success', "Data akun {$user->name} berhasil diperbarui.");
    }

    public function toggleUserStatus(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $user->update(['is_active' => !$user->is_active]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'toggle_user_status',
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'meta' => ['is_active' => (bool) $user->is_active],
        ]);

        $label = $user->is_active ? 'diaktifkan kembali' : 'dinonaktifkan';

        return redirect()->route('admin.users')->with('success', "Akun {$user->name} berhasil {$label}.");
    }

    public function resetUserPassword(Request $request, User $user)
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $user->update(['password' => Hash::make($validated['password'])]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'reset_user_password',
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'meta' => [],
        ]);

        return redirect()->route('admin.users')->with('success', "Kata sandi akun {$user->name} berhasil direset.");
    }

    /**
     * Endpoint polling ringan notifikasi back-office Admin.
     */
    public function apiNotifications(Request $request, AdminNotificationService $notifService)
    {
        $summary = $notifService->summary();

        if ($request->query('version') === $summary['version']) {
            return response()->json([
                'changed' => false,
                'version' => $summary['version'],
                'count' => $summary['count'],
            ]);
        }

        return response()->json([
            'changed' => true,
            'version' => $summary['version'],
            'count' => $summary['count'],
            'items' => $summary['items'],
            'activity_items' => $summary['activity_items'],
        ]);
    }
}
