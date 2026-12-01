<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="SiPUS membantu warga sekolah mengenal layanan perpustakaan dan mengakses sistem sesuai role akun.">
    <title>SiPUS | Perpustakaan Sekolah</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="home-page">
<header class="site-header">
    <a class="site-brand" href="index.php" aria-label="SiPUS Beranda">
        <img class="brand-mark" src="assets/sipus-emblem.png" alt="Logo SiPUS">
        <span><strong>SiPUS</strong><small>Perpustakaan Sekolah</small></span>
    </a>
    <nav class="site-nav" aria-label="Navigasi utama">
        <a class="nav-login" href="index.php?page=login">Masuk</a>
        <a class="button-primary" href="index.php?page=register">Daftar anggota</a>
    </nav>
</header>

<main>
    <section class="home-hero">
        <div class="hero-copy">
            <p class="hero-kicker"><span></span> Sistem Perpustakaan Sekolah</p>
            <h1>Temukan cerita dan pengetahuan <em>di perpustakaanmu.</em></h1>
            <p class="hero-description">SiPUS membantu siswa dan petugas mengakses layanan perpustakaan dalam satu tempat, dari katalog buku hingga sirkulasi peminjaman.</p>
            <div class="hero-actions">
                <a class="button-primary button-large" href="index.php?page=register">Buat akun anggota <span aria-hidden="true">→</span></a>
                <a class="button-secondary button-large" href="index.php?page=login">Masuk ke akun</a>
            </div>
            <p class="hero-note">Pendaftaran mandiri tersedia untuk anggota perpustakaan.</p>
        </div>
        <div class="hero-art" aria-label="Ilustrasi buku perpustakaan" role="img">
            <div class="art-orbit orbit-one"></div><div class="art-orbit orbit-two"></div>
            <div class="book book-back"><span></span><i></i></div>
            <div class="book book-mid"><span></span><i></i></div>
            <div class="book book-front"><span></span><i></i></div>
            <div class="art-caption"><span class="caption-dot"></span> Ruang untuk terus belajar</div>
        </div>
    </section>

    <section class="home-services" aria-labelledby="services-title">
        <div class="section-heading">
            <div><p class="section-kicker">Layanan SiPUS</p><h2 id="services-title">Semua layanan perpustakaan, lebih mudah diakses</h2></div>
            <p>Masuk dengan akunmu untuk melihat halaman sesuai peran.</p>
        </div>
        <div class="service-grid">
            <article class="service-card">
                <span class="service-icon icon-blue" aria-hidden="true">▤</span><span class="service-number">01</span>
                <h3>Katalog buku</h3><p>Rancangan katalog untuk mencari judul dan melihat ketersediaan buku.</p>
            </article>
            <article class="service-card">
                <span class="service-icon icon-green" aria-hidden="true">↔</span><span class="service-number">02</span>
                <h3>Sirkulasi</h3><p>Alur peminjaman dan pengembalian membantu pencatatan buku lebih tertata.</p>
            </article>
            <article class="service-card">
                <span class="service-icon icon-orange" aria-hidden="true">◎</span><span class="service-number">03</span>
                <h3>Akun sesuai role</h3><p>Admin, petugas, dan anggota melihat area yang disesuaikan dengan tugasnya.</p>
            </article>
        </div>
    </section>
</main>

<footer class="site-footer"><a class="footer-brand" href="index.php">SiPUS</a><span>Perpustakaan Sekolah</span><span class="footer-copy">© SiPUS · Sistem perpustakaan sekolah</span></footer>
</body>
</html>
