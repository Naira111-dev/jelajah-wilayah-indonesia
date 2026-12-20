<?php

declare(strict_types=1);

function e(mixed $nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url_halaman(string $page, array $params = []): string
{
    return '?' . http_build_query(array_merge(['page' => $page], $params));
}

function asset(string $path): string
{
    $path = ltrim($path, '/');
    $file = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $path);
    $versi = is_file($file) ? (string) filemtime($file) : '1';

    return $path . '?v=' . rawurlencode($versi);
}

function judul_wilayah(string $nama): string
{
    $judul = ucwords(strtolower($nama));

    return preg_replace_callback('/\b(dki|di|ikn)\b/i', static function (array $cocok): string {
        return strtoupper($cocok[0]);
    }, $judul) ?? $judul;
}

function tanpa_awalan_wilayah(string $nama): string
{
    return trim((string) preg_replace(
        '/^(?:KABUPATEN|KAB\.?\s+ADM\.?|KOTA\s+ADM\.?|KOTA)\s+/i',
        '',
        trim($nama)
    ));
}

function jenis_wilayah(string $nama): string
{
    return preg_match('/^KOTA(?:\s|$)/i', trim($nama)) === 1 ? 'kota' : 'kabupaten';
}

function format_kode(string $kode): string
{
    $kode = preg_replace('/\D/', '', $kode) ?? '';
    $bagian = [];
    foreach ([2, 2, 3, 3] as $panjang) {
        if ($kode === '') {
            break;
        }
        $bagian[] = substr($kode, 0, $panjang);
        $kode = substr($kode, $panjang);
    }
    if ($kode !== '') {
        $bagian[] = $kode;
    }

    return implode('.', $bagian);
}

function state_kosong(string $judul, string $pesan, string $labelTombol = '', string $href = ''): void
{
    echo '<section class="state state--kosong" role="status">';
    echo '<span class="state__ikon" aria-hidden="true">⌖</span>';
    echo '<h2>' . e($judul) . '</h2><p>' . e($pesan) . '</p>';
    if ($labelTombol !== '' && $href !== '') {
        echo '<a class="btn btn--hijau" href="' . e($href) . '">' . e($labelTombol) . '</a>';
    }
    echo '</section>';
}

function state_error(string $pesan): void
{
    echo '<section class="state state--error" role="alert">';
    echo '<span class="state__ikon" aria-hidden="true">!</span>';
    echo '<h2>Data belum tersedia</h2><p>' . e($pesan) . '</p>';
    echo '</section>';
}
