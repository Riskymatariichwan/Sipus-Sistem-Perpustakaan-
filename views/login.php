<?php
declare(strict_types=1);
$error = $_SESSION['login_error'] ?? '';
$success = $_SESSION['register_success'] ?? '';
unset($_SESSION['login_error']);
unset($_SESSION['register_success']);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | SiPUS</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-page">
<main class="login-card">
    <a class="login-brand-link" href="index.php?page=home" aria-label="Kembali ke beranda SiPUS">
        <img class="brand-mark" src="assets/sipus-emblem.png" alt="Logo SiPUS">
    </a>
    <p class="eyebrow">Sistem Perpustakaan Sekolah</p>
    <h1>Masuk ke SiPUS</h1>
    <p class="muted">Gunakan akun admin, petugas, atau anggota yang telah terdaftar.</p>
    <?php if ($success !== ''): ?><p class="success" role="status"><?= e((string) $success) ?></p><?php endif; ?>
    <?php if ($error !== ''): ?><p class="alert" role="alert"><?= e((string) $error) ?></p><?php endif; ?>
    <form method="post" action="index.php?action=login">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label for="username">Nama pengguna</label>
        <input id="username" name="username" type="text" maxlength="50" autocomplete="username" required autofocus>
        <label for="password">Kata sandi</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        <button type="submit">Masuk</button>
    </form>
    <p class="auth-links">Belum punya akun? <a href="index.php?page=register">Daftar sebagai anggota</a></p>
</main>
<script src="assets/app.js" defer></script>
</body>
</html>
