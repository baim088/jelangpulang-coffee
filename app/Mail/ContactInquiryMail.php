<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactInquiryMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array{name: string, channel: string, subject: string, message: string}  $payload
     */
    public function __construct(public array $payload) {}

    public function build(): static
    {
        $html = '<p><strong>Pesan baru dari halaman Kontak JelangPulang</strong></p>'
            . '<p><strong>Nama:</strong> ' . e($this->payload['name']) . '<br>'
            . '<strong>Kontak:</strong> ' . e($this->payload['channel']) . '<br>'
            . '<strong>Subjek:</strong> ' . e($this->payload['subject']) . '</p>'
            . '<p><strong>Isi Pesan:</strong><br>' . nl2br(e($this->payload['message'])) . '</p>';

        return $this->subject('[Kontak Kedai] ' . $this->payload['subject'])
            ->html($html);
    }
}
