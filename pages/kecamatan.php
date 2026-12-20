<?php

$judulHalaman = 'Kecamatan & Kelurahan';
$halamanAktif = 'kecamatan';
$cssHalaman = 'kecamatan';
$jsHalaman = 'kecamatan';
?>
<main class="container halaman-placeholder">
    <p class="eyebrow">Wilayah Indonesia</p>
    <h1 data-split-title>Jelajahi Kecamatan</h1>
    <p class="halaman-placeholder__keterangan">Placeholder: akan dikerjakan pada Tahap 4</p>
    <div class="grid-placeholder">
        <?php foreach (['Daftar kecamatan', 'Kelurahan dan desa', 'Detail wilayah'] as $judulKartu) { ?>
            <article class="kartu kartu--contoh" data-card>
                <p class="eyebrow">Penelusuran wilayah</p>
                <h2><?= e($judulKartu) ?></h2>
                <p>Konten halaman ini akan disiapkan pada tahap berikutnya.</p>
            </article>
        <?php } ?>
    </div>
</main>
