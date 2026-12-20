<?php

$judulHalaman = 'Kabupaten & Kota';
$halamanAktif = 'kabupaten';
$cssHalaman = 'kabupaten';
$jsHalaman = 'kabupaten';
?>
<main class="container halaman-placeholder">
    <p class="eyebrow">Wilayah Indonesia</p>
    <h1 data-split-title>Jelajahi Kabupaten &amp; Kota</h1>
    <p class="halaman-placeholder__keterangan">Placeholder: akan dikerjakan pada Tahap 3</p>
    <div class="grid-placeholder">
        <?php foreach (['Daftar kabupaten dan kota', 'Pilih provinsi', 'Detail wilayah'] as $judulKartu) { ?>
            <article class="kartu kartu--contoh" data-card>
                <p class="eyebrow">Penelusuran wilayah</p>
                <h2><?= e($judulKartu) ?></h2>
                <p>Konten halaman ini akan disiapkan pada tahap berikutnya.</p>
            </article>
        <?php } ?>
    </div>
</main>
