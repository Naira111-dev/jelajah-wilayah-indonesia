<?php

declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/src/helpers.php';
require_once __DIR__ . '/src/ApiClient.php';

$halaman = (string) ($_GET['page'] ?? 'beranda');
$halamanDiizinkan = ['beranda', 'provinsi', 'kabupaten', 'kecamatan'];
$kodeStatus = in_array($halaman, $halamanDiizinkan, true) ? 200 : 404;
$fileHalaman = $kodeStatus === 200
    ? __DIR__ . '/pages/' . $halaman . '.php'
    : __DIR__ . '/pages/404.php';

http_response_code($kodeStatus);

ob_start();
require $fileHalaman;
$kontenHalaman = (string) ob_get_clean();

require __DIR__ . '/partials/header.php';
echo $kontenHalaman;
require __DIR__ . '/partials/footer.php';
