<?php

namespace App\Http\Controllers;

use App\Mail\RegisterOtpMail;
use App\Models\EmailOtp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    private const OTP_EXPIRE_MINUTES = 10;
    private const OTP_RESEND_COOLDOWN_SECONDS = 60;
    private const OTP_MAX_ATTEMPTS = 5;
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        // Cek login via email atau phone
        $user = User::where('email', $credentials['email'])
            ->orWhere('phone', $credentials['email'])
            ->first();

        if ($user && Hash::check($credentials['password'], $user->password)) {
            if (!$user->is_active) {
                return back()->withInput()->with('error', 'Akun Anda dinonaktifkan. Silakan hubungi admin.');
            }

            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            return $this->redirectBasedOnRole($user);
        }

        return back()->withInput()->with('error', 'Email atau kata sandi tidak cocok.');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
            'phone' => filled($request->input('phone')) ? trim((string) $request->input('phone')) : null,
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|string|email|max:100|unique:users,email',
            'phone' => 'nullable|string|max:20|unique:users,phone',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email ini sudah terdaftar.',
            'phone.unique' => 'Nomor WhatsApp ini sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $record = EmailOtp::updateOrCreate(
            ['email' => $validated['email']],
            [
                'name' => trim($validated['name']),
                'phone' => $validated['phone'],
                'password' => Hash::make($validated['password']),
                'otp_hash' => '',
                'attempts' => 0,
                'expires_at' => now()->addMinutes(self::OTP_EXPIRE_MINUTES),
                'resend_available_at' => now(),
            ]
        );

        if (!$this->issueAndSendRegisterOtp($record)) {
            $record->delete();

            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Gagal mengirim kode OTP ke email Anda. Silakan periksa alamat email atau coba beberapa saat lagi.');
        }

        $request->session()->put('pending_otp_email', $record->email);

        return redirect()->route('register.verify')
            ->with('success', 'Kode OTP 6 digit telah dikirim ke email Anda. Masukkan kode untuk menyelesaikan pendaftaran.');
    }

    public function showVerifyOtp(Request $request)
    {
        $email = $request->session()->get('pending_otp_email');
        if (!$email) {
            return redirect()->route('register')
                ->with('error', 'Sesi verifikasi pendaftaran tidak ditemukan. Silakan isi formulir daftar kembali.');
        }

        $record = EmailOtp::where('email', $email)->first();
        if (!$record) {
            $request->session()->forget('pending_otp_email');

            return redirect()->route('register')
                ->with('error', 'Data pendaftaran sudah tidak berlaku. Silakan daftar ulang.');
        }

        $cooldownRemaining = $record->resend_available_at && $record->resend_available_at->isFuture()
            ? (int) now()->diffInSeconds($record->resend_available_at, false)
            : 0;

        return view('auth.verify-otp', [
            'email' => $record->email,
            'cooldownRemaining' => max(0, $cooldownRemaining),
            'expireMinutes' => self::OTP_EXPIRE_MINUTES,
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $email = $request->session()->get('pending_otp_email');
        if (!$email) {
            return redirect()->route('register')
                ->with('error', 'Sesi verifikasi pendaftaran tidak ditemukan. Silakan daftar ulang.');
        }

        $validated = $request->validate([
            'otp' => 'required|digits:6',
        ], [
            'otp.required' => 'Kode OTP 6 digit wajib diisi.',
            'otp.digits' => 'Kode OTP harus terdiri dari tepat 6 digit angka.',
        ]);

        $record = EmailOtp::where('email', $email)->first();
        if (!$record) {
            $request->session()->forget('pending_otp_email');

            return redirect()->route('register')
                ->with('error', 'Data pendaftaran tidak ditemukan. Silakan daftar ulang.');
        }

        if ($record->expires_at->isPast()) {
            return back()->with('error', 'Kode OTP sudah kedaluwarsa. Klik Kirim Ulang Kode OTP untuk meminta kode baru.');
        }

        if ($record->attempts >= self::OTP_MAX_ATTEMPTS || empty($record->otp_hash)) {
            return back()->with('error', 'Batas percobaan kode OTP habis. Silakan klik Kirim Ulang Kode OTP untuk kode baru.');
        }

        if (!Hash::check($validated['otp'], $record->otp_hash)) {
            $record->increment('attempts');
            $remaining = max(0, self::OTP_MAX_ATTEMPTS - $record->attempts);

            if ($remaining === 0) {
                $record->update(['otp_hash' => '']);

                return back()->with('error', 'Kode OTP tidak sesuai dan batas percobaan habis. Silakan klik Kirim Ulang Kode OTP.');
            }

            return back()
                ->withErrors(['otp' => "Kode OTP tidak sesuai. Sisa percobaan: {$remaining} kali."]);
        }

        if (User::where('email', $record->email)->exists()) {
            $record->delete();
            $request->session()->forget('pending_otp_email');

            return redirect()->route('login')
                ->with('error', 'Email ini sudah terdaftar. Silakan masuk ke akun Anda.');
        }

        if ($record->phone && User::where('phone', $record->phone)->exists()) {
            $record->delete();
            $request->session()->forget('pending_otp_email');

            return redirect()->route('register')
                ->with('error', 'Nomor WhatsApp sudah dipakai akun lain. Silakan daftar dengan nomor berbeda.');
        }

        $user = DB::transaction(function () use ($record) {
            $created = new User([
                'name' => $record->name,
                'email' => $record->email,
                'phone' => $record->phone,
                'password' => $record->password,
                'role' => 'user',
                'is_active' => true,
            ]);
            $created->email_verified_at = now();
            $created->save();

            $record->delete();

            return $created;
        });

        $request->session()->forget('pending_otp_email');
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('catalog.index')
            ->with('success', "Selamat datang, {$user->name}! Email terverifikasi dan akun berhasil dibuat.");
    }

    public function resendOtp(Request $request)
    {
        $email = $request->session()->get('pending_otp_email');
        if (!$email) {
            return redirect()->route('register')
                ->with('error', 'Sesi verifikasi tidak ditemukan. Silakan daftar ulang.');
        }

        $record = EmailOtp::where('email', $email)->first();
        if (!$record) {
            $request->session()->forget('pending_otp_email');

            return redirect()->route('register')
                ->with('error', 'Data pendaftaran tidak ditemukan. Silakan daftar ulang.');
        }

        if ($record->resend_available_at && $record->resend_available_at->isFuture()) {
            $seconds = max(1, (int) now()->diffInSeconds($record->resend_available_at, false));

            return back()->with('error', "Tunggu {$seconds} detik lagi sebelum meminta kode OTP baru.");
        }

        if (!$this->issueAndSendRegisterOtp($record)) {
            return back()->with('error', 'Gagal mengirim ulang kode OTP. Silakan coba beberapa saat lagi.');
        }

        return back()->with('success', 'Kode OTP baru 6 digit telah dikirim ke email Anda.');
    }

    private function issueAndSendRegisterOtp(EmailOtp $record): bool
    {
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $record->update([
            'otp_hash' => Hash::make($otp),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(self::OTP_EXPIRE_MINUTES),
            'resend_available_at' => now()->addSeconds(self::OTP_RESEND_COOLDOWN_SECONDS),
        ]);

        try {
            Mail::to($record->email)->send(new RegisterOtpMail(
                $record->name,
                $otp,
                self::OTP_EXPIRE_MINUTES
            ));

            return true;
        } catch (\Throwable) {
            return false;
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda telah berhasil keluar.');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|string|email|max:100',
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $neutralMessage = 'Jika email tersebut terdaftar sebagai akun pelanggan aktif, tautan atur ulang kata sandi telah dikirim.';

        $user = User::where('email', $validated['email'])->first();

        // Batasi fitur lupa kata sandi khusus untuk akun pelanggan (role: user) yang aktif.
        if (!$user || $user->role !== 'user' || !$user->is_active) {
            return back()->with('success', $neutralMessage);
        }

        $status = Password::sendResetLink(['email' => $user->email]);

        if ($status === Password::RESET_THROTTLED) {
            return back()->withInput()->with('error', 'Permintaan baru saja dikirim. Tunggu sebentar sebelum meminta ulang.');
        }

        return back()->with('success', $neutralMessage);
    }

    public function showResetPassword(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'token' => 'required|string',
            'email' => 'required|string|email|max:100',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $target = User::where('email', $validated['email'])->first();
        if (!$target || $target->role !== 'user' || !$target->is_active) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Tautan atur ulang kata sandi tidak valid atau tidak berlaku untuk akun ini.']);
        }

        $status = Password::reset(
            [
                'email' => $validated['email'],
                'password' => $validated['password'],
                'password_confirmation' => $request->input('password_confirmation'),
                'token' => $validated['token'],
            ],
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->setRememberToken(Str::random(60));
                $user->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('success', 'Kata sandi berhasil diperbarui. Silakan masuk dengan kata sandi baru Anda.');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Tautan atur ulang kata sandi tidak valid atau sudah kedaluwarsa.']);
    }

    private function redirectBasedOnRole(User $user)
    {
        if ($user->isAdmin()) {
            return redirect()->intended('/admin/dashboard');
        }

        if ($user->isKasir()) {
            return redirect()->intended('/kasir/antrean');
        }

        return redirect()->intended(route('catalog.index'));
    }
}
