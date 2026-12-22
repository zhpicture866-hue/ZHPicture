<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;

class Turnstile implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Lewati verifikasi di lokal (key uji sudah selalu lolos, ini opsional)
        $secret = config('services.turnstile.secret_key');

        if (! $secret) {
            $fail('Konfigurasi captcha belum lengkap.');
            return;
        }

        try {
            $ok = Http::asForm()->timeout(5)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret'   => $secret,
                    'response' => (string) $value,
                    'remoteip' => request()->ip(),
                ])->json('success');
        } catch (\Throwable $e) {
            report($e);
            $ok = false;
        }

        if (! $ok) {
            $fail('Verifikasi captcha gagal, silakan coba lagi.');
        }
    }
}