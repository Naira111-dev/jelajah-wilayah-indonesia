<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Atlas digital untuk menjelajahi hierarki wilayah Indonesia.">
    <title><?= e(($judulHalaman ?? NAMA_SITUS) . ' — ' . NAMA_SITUS) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Manrope:wght@400;500;600;700&family=Newsreader:opsz,wght@6..72,500;6..72,600;6..72,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('assets/css/base.css')) ?>">
    <?php if (!empty($cssHalaman) && is_file(__DIR__ . '/../assets/css/' . basename($cssHalaman) . '.css')) { ?>
        <link rel="stylesheet" href="<?= e(asset('assets/css/' . basename($cssHalaman) . '.css')) ?>">
    <?php } ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.css">
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
    <header class="site-header">
        <nav class="navbar container" aria-label="Navigasi utama">
            <a class="brand" href="<?= e(url_halaman('beranda')) ?>" aria-label="Jelajah Wilayah, beranda">
                <span class="brand__logo" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none"><path d="M16 3 19 13l10 3-10 3-3 10-3-10-10-3 10-3 3-10Z" stroke="currentColor" stroke-width="2"/><circle cx="16" cy="16" r="3" fill="currentColor"/></svg>
                </span>
                <span class="brand__teks">
                    <span class="brand__nama">Jelajah Wilayah</span>
                    <span class="brand__subjudul">ATLAS DIGITAL NUSANTARA</span>
                </span>
            </a>
            <div class="navbar__menu">
                <a class="navbar__tautan<?= ($halamanAktif ?? '') === 'beranda' ? ' is-active' : '' ?>" href="<?= e(url_halaman('beranda')) ?>">Beranda</a>
                <a class="navbar__tautan<?= in_array(($halamanAktif ?? ''), ['provinsi', 'kabupaten', 'kecamatan'], true) ? ' is-active' : '' ?>" href="<?= e(url_halaman('provinsi')) ?>">Provinsi</a>
            </div>
            <div class="navbar__aksi">
                <a class="btn btn--hijau navbar__mulai" href="<?= e(url_halaman('provinsi')) ?>">
                    <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M10 2.5 12 8l5.5 2-5.5 2-2 5.5L8 12l-5.5-2L8 8l2-5.5Z" fill="none" stroke="currentColor" stroke-width="1.5"/><circle cx="10" cy="10" r="1.6" fill="currentColor"/></svg>
                    <span>Mulai Jelajah</span>
                </a>
                <a class="navbar__profil" href="<?= e(url_halaman('provinsi')) ?>" aria-label="Mulai penelusuran wilayah">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="8" r="3.2" stroke="currentColor" stroke-width="1.7"/><path d="M5.5 20c.5-3.5 2.7-5.3 6.5-5.3s6 1.8 6.5 5.3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                </a>
            </div>
        </nav>
    </header>
