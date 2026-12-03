<?php
declare(strict_types=1);
$error = $_SESSION['register_error'] ?? '';
unset($_SESSION['register_error']);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Anggota | SiPUS</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-page">
<main class="login-card">
    <a class="login-brand-link" href="index.php?page=home" aria-label="Kembali ke beranda SiPUS">
        <img class="brand-mark" src="assets/sipus-emblem.png" alt="Logo SiPUS">
    </a>
    <p class="eyebrow">Pendaftaran Anggota</p>
    <h1>Buat akun SiPUS</h1>
    <p class="muted">Daftar sebagai anggota perpustakaan untuk menggunakan SiPUS.</p>
    <?php if ($error !== ''): ?><p class="alert" role="alert"><?= e((string) $error) ?></p><?php endif; ?>
    <form method="post" action="index.php?action=register" data-password-match>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label for="name">Nama lengkap</label>
        <input id="name" name="name" type="text" maxlength="100" autocomplete="name" required>
        <label for="username">Nama pengguna</label>
        <input id="username" name="username" type="text" minlength="3" maxlength="50" pattern="[A-Za-z0-9._-]+" autocomplete="username" required>
        <label for="class_name">Kelas <span class="optional">(opsional)</span></label>
        <input id="class_name" name="class_name" type="text" maxlength="50" placeholder="Contoh: XI PPLG 1">
        <label for="password">Kata sandi</label>
        <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" data-password required>
        <label for="password_confirmation">Konfirmasi kata sandi</label>
        <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" data-password-confirmation required>
        <button type="submit">Daftar</button>
    </form>
    <p class="auth-links">Sudah punya akun? <a href="index.php?page=login">Masuk</a></p>
</main>
<script src="assets/app.js" defer></script>
</body>
</html>
