<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RegisterOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $recipientName,
        public string $otpCode,
        public int $expireMinutes = 10,
    ) {}

    public function build(): static
    {
        $html = '<div style="font-family: Arial, sans-serif; color: #2b211b; line-height: 1.6;">'
            . '<h2 style="margin-bottom: 8px; color: #4a2e1b;">Verifikasi Email Pendaftaran JelangPulang</h2>'
            . '<p>Halo, <strong>' . e($this->recipientName) . '</strong>!</p>'
            . '<p>Gunakan kode OTP 6 digit berikut untuk mengaktifkan akun pelanggan Anda:</p>'
            . '<div style="margin: 18px 0; padding: 14px 20px; background: #faf6f0; border: 1px solid #dfd3c3; border-radius: 10px; display: inline-block; font-size: 28px; font-weight: bold; letter-spacing: 6px; color: #3a2315;">'
            . e($this->otpCode)
            . '</div>'
            . '<p style="font-size: 13px; color: #5c4b41;">Kode ini berlaku selama <strong>' . $this->expireMinutes . ' menit</strong> dan hanya dapat dipakai satu kali. Jangan bagikan kode ini kepada siapa pun.</p>'
            . '<p style="font-size: 12px; color: #7a6a60;">Jika Anda tidak merasa mendaftar di JelangPulang, abaikan saja email ini.</p>'
            . '</div>';

        return $this->subject('Kode Verifikasi OTP Pendaftaran - JelangPulang')
            ->html($html);
    }
}
