<?php

$judulHalaman = 'Jelajah Wilayah Indonesia';
$halamanAktif = 'beranda';
$cssHalaman = 'beranda';
$jsHalaman = 'beranda';
?>
<main class="container halaman-placeholder">
    <p class="eyebrow">Atlas Digital Nusantara</p>
    <h1 data-split-title>Jelajah Wilayah Indonesia</h1>
    <p class="halaman-placeholder__keterangan">Placeholder: akan dikerjakan pada Tahap 1</p>
    <section class="kartu kartu--api" aria-labelledby="uji-api">
        <h2 id="uji-api">Koneksi API Wilayah Indonesia</h2>
        <?php try { ?>
            <?php $daftarProvinsi = Wilayah::provinsi(); ?>
            <p>Data tersedia untuk <strong><?= e(count($daftarProvinsi)) ?></strong> provinsi.</p>
        <?php } catch (ApiException $kesalahanApi) { ?>
            <?php state_error($kesalahanApi->getMessage()); ?>
        <?php } ?>
    </section>
    <div class="grid-placeholder">
        <?php foreach (['Jelajahi provinsi', 'Telusuri kabupaten dan kota', 'Temukan kecamatan dan desa'] as $judulKartu) { ?>
            <article class="kartu kartu--contoh" data-card>
                <p class="eyebrow">Penelusuran wilayah</p>
                <h2><?= e($judulKartu) ?></h2>
                <p>Konten halaman ini akan disiapkan pada tahap berikutnya.</p>
            </article>
        <?php } ?>
    </div>
</main>
