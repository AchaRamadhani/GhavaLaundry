<?php $nota = trim($_GET['nota'] ?? ''); ?>
<main>
    <section class="public-hero" id="beranda">
        <div class="public-hero-content">
            <h1>Laundry Bersih,<br>Rapi dan <span>Tepat Waktu</span></h1>
            <p>Ghava Laundry siap memberikan layanan terbaik untuk pakaian Anda dengan proses modern dan hasil memuaskan.</p>
            <div class="hero-actions">
                <a class="hero-primary" href="#tracking">Lacak Cucian Anda</a>
                <a class="hero-secondary" id="hubungi" href="https://wa.me/6281234567890">Hubungi Kami <small>via WhatsApp</small></a>
            </div>
            <div class="trust-note">Data cucian Anda aman dan terpercaya</div>
        </div>
        <div class="hero-visual" aria-hidden="true">
            <div class="hero-bubbles"><span></span><span></span><span></span><span></span></div>
            <div class="folded-towels towel-one"></div>
            <div class="folded-towels towel-two"></div>
            <div class="hero-washer"><div class="hero-washer-panel"></div><div class="hero-washer-door"></div></div>
            <div class="hero-basket"></div>
            <div class="hero-plant"></div>
        </div>
    </section>

    <section class="services-section" id="layanan">
        <h2>Layanan Kami</h2>
        <p>Berbagai layanan terbaik untuk kebutuhan laundry Anda</p>
        <div class="service-grid">
            <article><span class="service-icon shirt"></span><h3>Cuci Bersih</h3><p>Pakaian dicuci dengan deterjen berkualitas untuk hasil bersih dan wangi.</p></article>
            <article><span class="service-icon iron"></span><h3>Setrika Rapi</h3><p>Pakaian disetrika dengan rapi sehingga siap dipakai kapan saja.</p></article>
            <article><span class="service-icon towel"></span><h3>Layanan Kilat</h3><p>Pengerjaan cepat dan tepat waktu sesuai dengan kebutuhan Anda.</p></article>
            <article><span class="service-icon shield"></span><h3>Aman & Terpercaya</h3><p>Kami menjaga setiap pakaian Anda dengan perhatian terbaik.</p></article>
        </div>
    </section>

    <section class="public-tracking" id="tracking">
        <div class="tracking-art" aria-hidden="true">
            <div class="phone-card"></div>
            <div class="magnifier"></div>
            <div class="mini-towels"></div>
        </div>
        <div class="tracking-copy">
            <h2>Lacak Status Cucian Anda</h2>
            <p>Masukkan nomor nota cucian untuk melihat perkembangan cucian Anda secara real-time.</p>
        </div>
        <form class="tracking-form" method="get">
            <input type="hidden" name="page" value="tracking">
            <input name="nota" value="<?= e($nota) ?>" placeholder="Masukkan No. Nota / ID Pelanggan">
            <small>Contoh: GL20250608-001</small>
            <button type="submit">Lacak Sekarang</button>
        </form>
    </section>

    <section class="about-strip" id="tentang">
        <strong>Ghava Laundry</strong> membantu pelanggan memantau cucian dari antrean sampai selesai dengan layanan yang bersih, rapi, dan tepat waktu.
    </section>
</main>

<?php if (!empty($showLoginModal)): ?>
    <?php require __DIR__ . '/login-modal.php'; ?>
<?php endif; ?>
