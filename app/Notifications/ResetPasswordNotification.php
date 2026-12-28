<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends ResetPassword
{
    /**
     * Membuat isi email reset password dalam Bahasa Indonesia.
     */
    public function toMail($notifiable): MailMessage
    {
        $resetUrl = route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        $expire = config(
            'auth.passwords.' . config('auth.defaults.passwords') . '.expire'
        );

        return (new MailMessage)
            ->subject('Permintaan Reset Kata Sandi - Analisis Transaksi')
            ->greeting('Halo!')
            ->line('Kami menerima permintaan untuk mengatur ulang kata sandi akun Analisis Transaksi Anda.')
            ->line('Klik tombol di bawah ini untuk membuat kata sandi baru.')
            ->action('Atur Ulang Kata Sandi', $resetUrl)
            ->line("Tautan ini hanya berlaku selama {$expire} menit.")
            ->line('Jika Anda tidak merasa meminta pengaturan ulang kata sandi, abaikan email ini. Kata sandi akun Anda tidak akan berubah.')
            ->salutation('Salam, Tim Analisis Transaksi');
    }
}
