    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <section class="footer-brand">
                    <a class="footer-brand__nama" href="<?= e(url_halaman('beranda')) ?>">Jelajah Wilayah</a>
                    <p>Platform digital atlas penelusuran hierarki administrasi dan geospasial Nusantara, dari cakupan nasional hingga unit lingkungan desa.</p>
                    <span class="badge badge--mint">Versi Geospasial 2025.1</span>
                </section>
                <section>
                    <h2 class="footer__judul">Tingkat Wilayah</h2>
                    <ul class="footer__daftar footer__statistik">
                        <li><span>Provinsi</span><strong>38</strong></li>
                        <li><span>Kabupaten &amp; Kota</span><strong>514</strong></li>
                        <li><span>Kecamatan</span><strong>7.277</strong></li>
                        <li><span>Kelurahan &amp; Desa</span><strong>83.971</strong></li>
                    </ul>
                </section>
                <section>
                    <h2 class="footer__judul">Sumber Resmi Data</h2>
                    <ul class="footer__daftar">
                        <li>Kementerian Dalam Negeri RI (Kemendagri)</li>
                        <li>Badan Pusat Statistik (BPS Republik Indonesia)</li>
                        <li>Badan Informasi Geospasial (BIG)</li>
                        <li>Data Terbuka Kode Administrasi Wilayah</li>
                    </ul>
                    <p class="footer__api">API: emsifa.github.io/api-wilayah-indonesia</p>
                </section>
                <section>
                    <h2 class="footer__judul">Tautan &amp; Pengembang</h2>
                    <ul class="footer__daftar">
                        <li><a href="https://github.com/emsifa/api-wilayah-indonesia">Dokumentasi API Publik</a></li>
                        <li><a href="https://www.iso.org/standard/53798.html">Standar Metadata ISO 19115</a></li>
                        <li><a href="https://opendatacommons.org/licenses/odbl/">Lisensi Data Terbuka (ODbL)</a></li>
                    </ul>
                </section>
            </div>
            <div class="footer-bottom">
                <p>Hak Cipta © 2025 Inisiatif Atlas Digital Nusantara. Dikelola untuk kepentingan riset, perencanaan, dan publik.</p>
                <p>Desain Kartografis Editorial <span aria-hidden="true">•</span> Lisensi Data Terbuka</p>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.min.js"></script>
    <script type="module" src="<?= e(asset('assets/js/app.js')) ?>"></script>
    <?php if (!empty($jsHalaman) && is_file(__DIR__ . '/../assets/js/' . basename($jsHalaman) . '.js')) { ?>
        <script type="module" src="<?= e(asset('assets/js/' . basename($jsHalaman) . '.js')) ?>"></script>
    <?php } ?>
</body>
</html>
