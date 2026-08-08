<?php

namespace App\Services;

use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BrevoMailer
{
    /**
     * Send an email using Brevo's HTTP API instead of SMTP.
     * This bypasses Render's SMTP port blocking on the free tier.
     */
    public static function send(string $toEmail, string $toName, Mailable $mailable): bool
    {
        // render() internally calls build() on the Mailable,
        // which sets the subject and renders the view to HTML.
        $html = $mailable->render();
        $subject = $mailable->subject;

        $response = Http::withHeaders([
            'api-key' => config('services.brevo.api_key'),
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ])->post('https://api.brevo.com/v3/smtp/email', [
            'sender' => [
                'name' => config('mail.from.name'),
                'email' => config('mail.from.address'),
            ],
            'to' => [
                ['email' => $toEmail, 'name' => $toName],
            ],
            'subject' => $subject,
            'htmlContent' => $html,
        ]);

        if ($response->failed()) {
            Log::error('Brevo API mail failed: ' . $response->body());
            return false;
        }

        return true;
    }
}