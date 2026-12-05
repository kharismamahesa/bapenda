<?php

namespace App\Mail;

use App\Models\Pengaduan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PengaduanReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Pengaduan $pengaduan,
        public string $balasan,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Balasan Pengaduan ' . ($this->pengaduan->kode ?: '#' . $this->pengaduan->id),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.pengaduan-reply',
        );
    }
}
