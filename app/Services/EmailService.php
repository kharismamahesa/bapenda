<?php

namespace App\Services;

use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\View;

class EmailService
{
    /**
     * Kirim email HTML. Dapat dipanggil dari proses mana pun cukup dengan
     * menentukan tujuan, subjek, dan isi (HTML).
     *
     * @param  array{
     *     to_name?: string|null,
     *     cc?: string|array<int, string>|null,
     *     bcc?: string|array<int, string>|null,
     *     reply_to?: string|null,
     *     from?: array{address: string, name?: string|null}|null
     * }  $options
     */
    public function send(string $to, string $subject, string $html, array $options = []): void
    {
        $toName = $options['to_name'] ?? null;

        Mail::html($html, function (Message $message) use ($to, $toName, $subject, $options) {
            $message->to($to, $toName ?? '')
                ->subject($subject);

            if (! empty($options['from']['address'])) {
                $message->from($options['from']['address'], $options['from']['name'] ?? '');
            }

            if (! empty($options['reply_to'])) {
                $message->replyTo($options['reply_to']);
            }

            foreach ((array) ($options['cc'] ?? []) as $cc) {
                if ($cc !== '') {
                    $message->cc($cc);
                }
            }

            foreach ((array) ($options['bcc'] ?? []) as $bcc) {
                if ($bcc !== '') {
                    $message->bcc($bcc);
                }
            }
        });
    }

    /**
     * Kirim email menggunakan template Blade.
     *
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $options
     */
    public function sendView(string $to, string $subject, string $view, array $data = [], array $options = []): void
    {
        $this->send($to, $subject, View::make($view, $data)->render(), $options);
    }
}
