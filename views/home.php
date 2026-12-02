<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="SiPUS, sistem perpustakaan sekolah untuk mencari buku dan mengelola sirkulasi.">
    <title>SiPUS | Perpustakaan Sekolah</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="home-page library-home">
<header class="site-header library-header">
    <a class="site-brand" href="index.php?page=home" aria-label="SiPUS Beranda">
        <img class="brand-mark" src="assets/sipus-emblem.png" alt="Logo SiPUS">
        <span><strong>SiPUS</strong><small>Perpustakaan Sekolah</small></span>
    </a>
    <nav class="site-nav" aria-label="Navigasi utama">
        <a class="home-nav-link" href="#layanan">Layanan</a>
        <a class="nav-login" href="index.php?page=login">Masuk</a>
        <a class="button-primary" href="index.php?page=register">Daftar anggota <span aria-hidden="true">→</span></a>
    </nav>
</header>
<main>
    <section class="library-hero">
        <div class="library-hero-copy">
            <p class="hero-kicker"><span></span> SISTEM PERPUSTAKAAN SEKOLAH</p>
            <h1>Temukan buku favoritmu <em>di SiPUS.</em></h1>
            <p class="hero-description">Jelajahi katalog perpustakaan, lihat ketersediaan buku, dan nikmati proses peminjaman yang lebih tertata.</p>
            <div class="hero-actions">
                <a class="button-primary button-large" href="index.php?page=login">Masuk untuk mencari buku <span aria-hidden="true">→</span></a>
                <a class="button-secondary button-large" href="#layanan">Kenali layanan</a>
            </div>
            <div class="hero-trust-row"><span class="trust-icon">✓</span><span>Katalog, peminjaman, dan riwayat dalam satu tempat</span></div>
        </div>
        <div class="library-hero-visual" aria-label="Ilustrasi rak buku perpustakaan" role="img">
            <div class="visual-glow"></div><div class="visual-window"><span class="window-light"></span><span class="shelf-line shelf-one"></span><span class="shelf-line shelf-two"></span>
                <div class="shelf-books shelf-books-top"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
                <div class="shelf-books shelf-books-bottom"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
                <div class="reading-table"><span></span><b></b></div>
            </div>
            <div class="floating-book-card"><span class="mini-cover cover-blue">Si</span><span><strong>Mulai jelajahi</strong><small>Temukan bacaan berikutnya</small></span><b aria-hidden="true">↗</b></div>
            <div class="visual-caption"><span></span> Ruang untuk terus belajar</div>
        </div>
    </section>
    <section class="quick-search" aria-labelledby="search-heading">
        <div class="search-heading"><span class="search-icon" aria-hidden="true">⌕</span><div><p class="section-kicker">KATALOG DIGITAL</p><h2 id="search-heading">Cari daftar buku</h2></div></div>
        <p class="search-description">Masuk sebagai anggota untuk mencari judul, melihat stok, dan meminjam buku.</p>
        <a class="search-action" href="index.php?page=login">Buka katalog <span aria-hidden="true">→</span></a>
    </section>
    <section class="library-highlights" aria-label="Informasi layanan perpustakaan">
        <article class="highlight-item"><span class="highlight-icon highlight-blue" aria-hidden="true">▤</span><div><strong>Katalog buku</strong><small>Cari judul dan cek ketersediaan</small></div></article>
        <article class="highlight-item"><span class="highlight-icon highlight-green" aria-hidden="true">↔</span><div><strong>Sirkulasi tertata</strong><small>Peminjaman dan pengembalian tercatat</small></div></article>
        <article class="highlight-item"><span class="highlight-icon highlight-orange" aria-hidden="true">◷</span><div><strong>Aturan jelas</strong><small>Maksimal 3 buku selama 7 hari</small></div></article>
    </section>
    <section class="home-services library-services" id="layanan" aria-labelledby="services-title">
        <div class="section-heading"><div><p class="section-kicker">LAYANAN SIPUS</p><h2 id="services-title">Perpustakaan lebih mudah dijelajahi</h2></div><p>Masuk menggunakan akunmu untuk mengakses fitur sesuai peran.</p></div>
        <div class="service-grid">
            <article class="service-card library-service-card"><span class="service-icon icon-blue" aria-hidden="true">▤</span><span class="service-number">01</span><h3>Jelajahi katalog</h3><p>Cari buku berdasarkan judul atau pengarang, lalu lihat jumlah stok dan lokasi rak.</p><a href="index.php?page=login">Buka katalog <span aria-hidden="true">→</span></a></article>
            <article class="service-card library-service-card"><span class="service-icon icon-green" aria-hidden="true">↔</span><span class="service-number">02</span><h3>Pinjam dan kembalikan</h3><p>Data peminjaman, jatuh tempo, pengembalian, dan denda tercatat di sistem.</p><a href="index.php?page=login">Masuk ke SiPUS <span aria-hidden="true">→</span></a></article>
            <article class="service-card library-service-card"><span class="service-icon icon-orange" aria-hidden="true">◎</span><span class="service-number">03</span><h3>Akun sesuai peran</h3><p>Admin, petugas, dan anggota mendapatkan menu yang sesuai dengan tugasnya.</p><a href="index.php?page=login">Lihat dashboard <span aria-hidden="true">→</span></a></article>
        </div>
    </section>
    <section class="home-notice"><div class="notice-symbol" aria-hidden="true">i</div><div><p class="section-kicker">INFO PEMINJAMAN</p><h2>Siap memilih bacaan?</h2><p>Anggota dapat meminjam maksimal 3 buku. Lama peminjaman 7 hari, dengan denda Rp1.000 per hari jika terlambat.</p></div><a href="index.php?page=register">Daftar anggota <span aria-hidden="true">→</span></a></section>
</main>
<footer class="site-footer library-footer"><a class="footer-brand" href="index.php?page=home">SiPUS</a><span>Perpustakaan Sekolah</span><span class="footer-copy">© SiPUS · Sistem perpustakaan sekolah</span></footer>
</body>
</html>
