<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    public function __construct(public readonly string $resetUrl) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Reset Password Akun Guru BK — SIPPS SMK PGRI Telagasari')
            ->greeting('Halo, '.($notifiable->name ?? 'Guru BK').'!')
            ->line('Kami menerima permintaan untuk mengatur ulang kata sandi akun SIPPS Anda.')
            ->action('Buat Password Baru', $this->resetUrl)
            ->line('Tautan ini hanya berlaku selama 60 menit dan hanya dapat digunakan satu kali.')
            ->line('Jika Anda tidak meminta pengaturan ulang kata sandi, abaikan email ini.');
    }
}
