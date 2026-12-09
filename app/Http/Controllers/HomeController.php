<?php

namespace App\Http\Controllers;

use App\Mail\ContactInquiryMail;
use App\Models\Category;
use App\Models\Product;
use App\Models\StoreSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class HomeController extends Controller
{
    public function index()
    {
        if (auth()->check() && auth()->user()->role === 'user') {
            return redirect()->route('customer.profile');
        }

        // Menu unggulan dari database
        $featuredProducts = Product::where('is_featured', true)
            ->where('is_active', true)
            ->with(['category', 'addOns'])
            ->take(6)
            ->get();

        $categories = Category::where('is_active', true)
            ->where('slug', '!=', 'tambahan')
            ->orderBy('sort_order')
            ->get();

        $storeHours = StoreSetting::get('store_hours', '15:00 - 22:00 WIB');
        $storeAddress = StoreSetting::get('store_address', 'Jl. Sultan Hasanuddin Dalam No. 12, Melawai, Kebayoran Baru, Jakarta Selatan 12160');
        $storeTagline = StoreSetting::get('store_tagline', 'Satu gelas sebelum arah pulang');

        // Cek status buka/tutup berdasarkan jam operasional kedai (15:00 - 22:00)
        $currentHour = (int) now()->timezone('Asia/Jakarta')->format('H');
        $isOpen = ($currentHour >= 15 && $currentHour < 22);

        return view('customer.home', compact(
            'featuredProducts',
            'categories',
            'storeHours',
            'storeAddress',
            'storeTagline',
            'isOpen'
        ));
    }

    public function about()
    {
        $storeHours = StoreSetting::get('store_hours', '15:00 - 22:00 WIB');
        $storeAddress = StoreSetting::get('store_address', 'Jl. Sultan Hasanuddin Dalam No. 12, Melawai, Kebayoran Baru, Jakarta Selatan 12160');
        $storeTagline = StoreSetting::get('store_tagline', 'Satu gelas sebelum arah pulang');

        return view('customer.about', compact('storeHours', 'storeAddress', 'storeTagline'));
    }

    public function contact()
    {
        $storeHours = StoreSetting::get('store_hours', '15:00 - 22:00 WIB');
        $storeAddress = StoreSetting::get('store_address', 'Jl. Sultan Hasanuddin Dalam No. 12, Melawai, Kebayoran Baru, Jakarta Selatan 12160');
        $storePhone = StoreSetting::get('store_phone', '0812-3456-7890');
        $storeEmail = StoreSetting::get('store_email', 'halo@jelangpulang.id');

        return view('customer.contact', compact('storeHours', 'storeAddress', 'storePhone', 'storeEmail'));
    }

    public function sendContact(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'channel' => ['required', 'string', 'max:100'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'channel.required' => 'Email atau nomor WhatsApp Anda wajib diisi.',
            'subject.required' => 'Subjek pesan wajib diisi.',
            'message.required' => 'Detail kebutuhan atau pesan wajib diisi.',
        ]);

        $recipient = config('mail.from.address', 'halo@jelangpulang.id') ?: 'halo@jelangpulang.id';

        try {
            Mail::to($recipient)->send(new ContactInquiryMail($validated));

            return redirect()->route('contact')
                ->with('success', 'Pesan Anda berhasil dikirim melalui email. Tim JelangPulang akan segera menindaklanjuti.');
        } catch (\Throwable) {
            return redirect()->route('contact')
                ->withInput()
                ->with('error', 'Pesan email belum dapat dikirim saat ini. Silakan coba lagi atau hubungi lewat WhatsApp.');
        }
    }
}
