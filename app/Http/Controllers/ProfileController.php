<?php

namespace App\Http\Controllers;

use App\Models\EmailOtp;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Tampilkan Beranda & Profil Pelanggan
     */
    public function index()
    {
        $user = auth()->user();

        // Beranda pelanggan hanya untuk akun pelanggan (role: user)
        if ($user->role !== 'user') {
            $redirectRoute = $user->isAdmin() ? 'admin.dashboard' : 'kasir.antrean';

            return redirect()->route($redirectRoute)->with('error', 'Dashboard pelanggan hanya dapat diakses oleh akun pelanggan.');
        }

        // Pesanan yang sedang aktif (menunggu verifikasi / sedang diracik)
        $activeOrders = Order::where('user_id', $user->id)
            ->whereIn('status', ['menunggu_verifikasi', 'diproses'])
            ->latest()
            ->get();

        // Riwayat pesanan singkat (3 pesanan terakhir)
        $recentOrders = Order::where('user_id', $user->id)
            ->with(['items'])
            ->latest()
            ->take(3)
            ->get();

        return view('customer.profile', compact(
            'user',
            'activeOrders',
            'recentOrders'
        ));
    }

    /**
     * Update Data Profil (Nama, Email, WhatsApp)
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|string|email|max:100|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20|unique:users,phone,' . $user->id,
        ], [
            'name.required'  => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique'   => 'Email ini sudah digunakan oleh akun lain.',
        ]);

        $user->update($validated);

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
    }

    /**
     * Ganti Kata Sandi
     */
    public function updatePassword(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'current_password' => 'required|current_password',
            'password'         => 'required|string|min:6|confirmed',
        ], [
            'current_password.required'         => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak cocok.',
            'password.required'                 => 'Kata sandi baru wajib diisi.',
            'password.min'                      => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed'                => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Kata sandi Anda berhasil diperbarui.');
    }

    /**
     * Hapus Akun Pelanggan Secara Permanen (Khusus Role Customer)
     */
    public function destroy(Request $request)
    {
        $user = auth()->user();

        if ($user->role !== 'user') {
            $redirectRoute = $user->isAdmin() ? 'admin.dashboard' : 'kasir.antrean';

            return redirect()->route($redirectRoute)
                ->with('error', 'Penghapusan akun mandiri hanya berlaku untuk akun pelanggan.');
        }

        $hasActiveOrders = Order::where('user_id', $user->id)
            ->whereIn('status', ['menunggu_verifikasi', 'diproses'])
            ->exists();

        if ($hasActiveOrders) {
            return back()->with('error', 'Akun belum dapat dihapus karena Anda masih memiliki pesanan aktif yang sedang diproses.');
        }

        $request->validate([
            'delete_password' => 'required|current_password',
        ], [
            'delete_password.required'         => 'Masukkan kata sandi saat ini untuk mengonfirmasi penghapusan akun.',
            'delete_password.current_password' => 'Kata sandi yang Anda masukkan tidak cocok.',
        ]);

        DB::transaction(function () use ($user) {
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            EmailOtp::where('email', $user->email)->delete();
            $user->delete();
        });

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Akun Anda telah berhasil dihapus secara permanen.');
    }
}
