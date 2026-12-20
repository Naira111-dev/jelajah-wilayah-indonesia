<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ConfigTest extends TestCase
{
    // Skenario: konfigurasi API menyediakan nilai dasar yang tidak kosong.
    public function test_api_base_tidak_kosong(): void
    {
        require_once __DIR__ . '/../config/config.php';

        $this->assertNotEmpty(API_BASE, 'API_BASE tidak boleh kosong.');
    }

    // Skenario: URL API valid dan menggunakan HTTPS.
    public function test_api_base_berupa_url_https_valid(): void
    {
        require_once __DIR__ . '/../config/config.php';

        $this->assertNotFalse(filter_var(API_BASE, FILTER_VALIDATE_URL), 'API_BASE harus berupa URL yang valid.');
        $this->assertStringStartsWith('https://', API_BASE, 'API_BASE harus menggunakan HTTPS.');
    }

    // Skenario: URL API tidak diakhiri garis miring.
    public function test_api_base_tanpa_garis_miring_di_akhir(): void
    {
        require_once __DIR__ . '/../config/config.php';

        $this->assertStringEndsNotWith('/', API_BASE, 'API_BASE tidak boleh diakhiri garis miring.');
    }

    // Skenario: GitHub Actions menyediakan secret API untuk pengujian CI.
    public function test_secret_terbaca_di_github_actions(): void
    {
        if (getenv('GITHUB_ACTIONS') === 'true') {
            $this->assertNotEmpty(
                getenv('WILAYAH_API_BASE'),
                'Secret WILAYAH_API_BASE belum diisi di GitHub'
            );
        } else {
            $this->markTestSkipped('Hanya berlaku di GitHub Actions');
        }
    }
}
