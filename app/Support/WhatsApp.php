<?php

namespace App\Support;

class WhatsApp
{
    /** Ubah 08xx / +62 8xx / 8xx menjadi 628xx. Null jika nomor tidak valid. */
    public static function phone(?string $raw): ?string
    {
        $n = preg_replace('/\D+/', '', (string) $raw);

        if (str_starts_with($n, '0')) {
            $n = '62' . substr($n, 1);
        } elseif (str_starts_with($n, '8')) {
            $n = '62' . $n;
        }

        return strlen($n) >= 9 && strlen($n) <= 15 ? $n : null;
    }

    /**
     * Isi {sapaan} {nama} {nickname} serta [Nama] dan [Pagi/Siang/Sore].
     * Isian lain seperti [Tipe HP] dibiarkan untuk diisi manual di WhatsApp.
     */
    public static function render(string $body, string $name, ?string $nickname, string $sapaan, ?int $hour = null): string
    {
        $nick = trim((string) $nickname) !== '' ? $nickname : $name;
        $hour ??= (int) (new \DateTime('now', new \DateTimeZone('Asia/Jakarta')))->format('G');
        $time = $hour < 11 ? 'Pagi' : ($hour < 15 ? 'Siang' : ($hour < 18 ? 'Sore' : 'Malam'));

        $values = [
            '{sapaan}' => $sapaan,
            '{nama}' => $name,
            '{nickname}' => $nick,
            '[nama]' => $nick,
            '*nama*' => "*{$nick}*", // tetap tebal di WhatsApp
            '[pagi/siang/sore]' => $time,
        ];

        return preg_replace_callback(
            '~\{sapaan\}|\{nama\}|\{nickname\}|\[nama\]|\[pagi/siang/sore\]|\*nama\*~i',
            fn ($m) => $values[strtolower($m[0])],
            str_replace("\r\n", "\n", $body)
        );
    }

    public static function link(string $phone, string $message): string
    {
        return 'https://wa.me/' . $phone . '?text=' . rawurlencode($message);
    }
}
