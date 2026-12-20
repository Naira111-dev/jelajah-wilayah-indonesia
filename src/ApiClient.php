<?php

declare(strict_types=1);

class ApiException extends RuntimeException
{
}

class Wilayah
{
    public static function provinsi(): array
    {
        return self::ambil('provinces.json');
    }

    public static function kabupatenKota(string $idProv): array
    {
        return self::ambil('regencies/' . self::idValid($idProv, 2) . '.json');
    }

    public static function kecamatan(string $idKab): array
    {
        return self::ambil('districts/' . self::idValid($idKab, 4) . '.json');
    }

    public static function kelurahan(string $idKec): array
    {
        return self::ambil('villages/' . self::idValid($idKec, 7) . '.json');
    }

    public static function detailProvinsi(string $id): array
    {
        return self::ambil('province/' . self::idValid($id, 2) . '.json');
    }

    public static function detailKabupaten(string $id): array
    {
        return self::ambil('regency/' . self::idValid($id, 4) . '.json');
    }

    public static function detailKecamatan(string $id): array
    {
        return self::ambil('district/' . self::idValid($id, 7) . '.json');
    }

    public static function detailKelurahan(string $id): array
    {
        return self::ambil('village/' . self::idValid($id, 10) . '.json');
    }

    public static function ambil(string $path): array
    {
        $cache = self::bacaCache($path);
        if ($cache['segar']) {
            return $cache['data'];
        }

        $hasil = self::kirim($path);
        if ($hasil !== null) {
            self::simpanCache($path, $hasil);
            return $hasil;
        }

        if ($cache['data'] !== null) {
            return $cache['data'];
        }

        throw new ApiException('Data wilayah belum dapat dimuat. Periksa koneksi internet, lalu coba lagi.');
    }

    public static function ambilBanyak(array $paths): array
    {
        $hasil = [];
        $perluDiminta = [];
        $cacheLama = [];

        foreach ($paths as $path) {
            if (!is_string($path)) {
                throw new InvalidArgumentException('Jalur API harus berupa teks.');
            }

            $cache = self::bacaCache($path);
            if ($cache['segar']) {
                $hasil[$path] = $cache['data'];
            } else {
                $perluDiminta[$path] = $cache['data'];
                $cacheLama[$path] = $cache['data'];
            }
        }

        if ($perluDiminta === []) {
            return $hasil;
        }

        $respons = self::kirimBanyak(array_keys($perluDiminta));
        foreach ($perluDiminta as $path => $dataLama) {
            $dataBaru = $respons[$path] ?? null;
            if ($dataBaru !== null) {
                self::simpanCache($path, $dataBaru);
                $hasil[$path] = $dataBaru;
            } else {
                $hasil[$path] = $cacheLama[$path];
            }
        }

        if ($hasil !== [] && count(array_filter($hasil, static fn ($data): bool => $data !== null)) === 0) {
            throw new ApiException('Data wilayah belum dapat dimuat. Periksa koneksi internet, lalu coba lagi.');
        }

        return $hasil;
    }

    private static function idValid(string $id, int $panjang): string
    {
        if (preg_match('/^\d{' . $panjang . '}$/', $id) !== 1) {
            throw new InvalidArgumentException('Kode wilayah tidak sesuai format.');
        }

        return $id;
    }

    private static function pathValid(string $path): string
    {
        $path = ltrim($path, '/');
        if (
            $path === ''
            || str_contains($path, '..')
            || preg_match('~^[a-zA-Z0-9._/-]+$~', $path) !== 1
        ) {
            throw new InvalidArgumentException('Jalur data wilayah tidak valid.');
        }

        return $path;
    }

    private static function lokasiCache(string $path): string
    {
        return rtrim(CACHE_DIR, '/\\') . DIRECTORY_SEPARATOR . hash('sha256', self::pathValid($path)) . '.json';
    }

    private static function bacaCache(string $path): array
    {
        $file = self::lokasiCache($path);
        if (!is_file($file)) {
            return ['data' => null, 'segar' => false];
        }

        $isi = file_get_contents($file);
        $data = is_string($isi) ? json_decode($isi, true) : null;
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
            return ['data' => null, 'segar' => false];
        }

        return [
            'data' => $data,
            'segar' => time() - (int) filemtime($file) < CACHE_TTL,
        ];
    }

    private static function simpanCache(string $path, array $data): void
    {
        if (!is_dir(CACHE_DIR) && !mkdir(CACHE_DIR, 0775, true) && !is_dir(CACHE_DIR)) {
            return;
        }

        $isi = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if (!is_string($isi)) {
            return;
        }

        $fileSementara = self::lokasiCache($path) . '.' . uniqid('', true) . '.tmp';
        if (file_put_contents($fileSementara, $isi, LOCK_EX) !== false) {
            rename($fileSementara, self::lokasiCache($path));
        }
    }

    private static function kirim(string $path): ?array
    {
        $path = self::pathValid($path);
        if (!function_exists('curl_init')) {
            return null;
        }

        $curl = curl_init(API_BASE . '/' . $path);
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_CONNECTTIMEOUT => HTTP_TIMEOUT,
            CURLOPT_TIMEOUT => HTTP_TIMEOUT,
            CURLOPT_USERAGENT => 'Jelajah Wilayah/1.0',
        ]);
        $isi = curl_exec($curl);
        $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        curl_close($curl);

        return self::uraiRespons($isi, $status);
    }

    private static function kirimBanyak(array $paths): array
    {
        $hasil = [];
        if (!function_exists('curl_multi_init') || !function_exists('curl_init')) {
            return array_fill_keys($paths, null);
        }

        $multi = curl_multi_init();
        $handles = [];
        foreach ($paths as $path) {
            $path = self::pathValid($path);
            $curl = curl_init(API_BASE . '/' . $path);
            curl_setopt_array($curl, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_CONNECTTIMEOUT => HTTP_TIMEOUT,
                CURLOPT_TIMEOUT => HTTP_TIMEOUT,
                CURLOPT_USERAGENT => 'Jelajah Wilayah/1.0',
            ]);
            curl_multi_add_handle($multi, $curl);
            $handles[$path] = $curl;
        }

        do {
            $statusMulti = curl_multi_exec($multi, $aktif);
            if ($aktif > 0 && $statusMulti === CURLM_OK) {
                curl_multi_select($multi, 1.0);
            }
        } while ($aktif > 0 && $statusMulti === CURLM_OK);

        foreach ($handles as $path => $curl) {
            $isi = curl_multi_getcontent($curl);
            $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
            $hasil[$path] = self::uraiRespons($isi, $status);
            curl_multi_remove_handle($multi, $curl);
            curl_close($curl);
        }
        curl_multi_close($multi);

        return $hasil;
    }

    private static function uraiRespons(mixed $isi, int $status): ?array
    {
        if (!is_string($isi) || $status < 200 || $status >= 300) {
            return null;
        }

        $data = json_decode($isi, true);
        return json_last_error() === JSON_ERROR_NONE && is_array($data) ? $data : null;
    }
}
