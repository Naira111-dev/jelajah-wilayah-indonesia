<?php

$judulHalaman = 'Halaman tidak ditemukan';
$halamanAktif = '';
$cssHalaman = '';
$jsHalaman = '';
?>
<main class="container halaman-placeholder">
    <?php state_kosong(
        'Halaman tidak ditemukan',
        'Halaman yang Anda cari tidak tersedia. Kembali ke beranda untuk melanjutkan penelusuran.',
        'Ke beranda',
        url_halaman('beranda')
    ); ?>
</main>
