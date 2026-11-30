<?php

if (! function_exists('teks_bersih')) {
    /** Buang karakter kontrol & spasi berlebih, potong ke panjang maksimum (aman untuk UTF-8). */
    function teks_bersih(?string $s, int $maks): string
    {
        $s = (string) $s;
        $s = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F\x{200B}-\x{200F}\x{202A}-\x{202E}\x{2066}-\x{2069}]/u', '', $s) ?? '';
        $s = preg_replace('/[ \t]+/u', ' ', $s) ?? '';
        $s = preg_replace("/\n{3,}/", "\n\n", str_replace("\r", '', $s)) ?? '';

        return mb_substr(trim($s), 0, $maks);
    }
}

if (! function_exists('sel_csv')) {
    /** Cegah "CSV injection": sel yang diawali = + - @ dianggap teks oleh Excel. */
    function sel_csv($v): string
    {
        $v = (string) $v;

        return preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v;
    }
}

if (! function_exists('hash_ip')) {
    /** IP tidak disimpan mentah; yang disimpan HMAC-nya dengan garam rahasia dari .env. */
    function hash_ip(string $ip): string
    {
        $garam = config('Situs')->garamIp;
        if ($garam === '') {
            $garam = (string) config('Encryption')->key ?: 'ganti-IP_SALT-di-env';
        }

        return hash_hmac('sha256', $ip, $garam);
    }
}

if (! function_exists('tanggal_id')) {
    function tanggal_id(?string $waktu): string
    {
        if (! $waktu) {
            return '-';
        }
        $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $t = strtotime($waktu);

        return date('j', $t) . ' ' . $bulan[(int) date('n', $t) - 1] . ' ' . date('Y, H.i', $t);
    }
}
