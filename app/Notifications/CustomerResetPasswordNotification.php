<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class CustomerResetPasswordNotification extends ResetPassword
{
    public function toMail(mixed $notifiable): MailMessage
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        $expireMinutes = config('auth.passwords.' . config('auth.defaults.passwords') . '.expire', 60);

        return (new MailMessage)
            ->subject('Atur Ulang Kata Sandi - JelangPulang')
            ->greeting('Halo, ' . ($notifiable->name ?? 'Pelanggan JelangPulang') . '!')
            ->line('Kami menerima permintaan untuk mengatur ulang kata sandi akun pelanggan Anda di JelangPulang.')
            ->action('Atur Ulang Kata Sandi', $url)
            ->line("Tautan ini berlaku selama {$expireMinutes} menit.")
            ->line('Jika Anda tidak merasa meminta pengaturan ulang kata sandi, abaikan saja email ini.');
    }
}
