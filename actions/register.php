<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_is_valid($_POST['csrf_token'] ?? null)) {
    http_response_code(400);
    exit('Permintaan pendaftaran tidak valid. Muat ulang halaman lalu coba lagi.');
}

$name = trim((string) ($_POST['name'] ?? ''));
$username = trim((string) ($_POST['username'] ?? ''));
$className = trim((string) ($_POST['class_name'] ?? ''));
$password = (string) ($_POST['password'] ?? '');
$passwordConfirmation = (string) ($_POST['password_confirmation'] ?? '');

if ($name === '' || strlen($name) > 100) {
    $_SESSION['register_error'] = 'Nama wajib diisi dan maksimal 100 karakter.';
    header('Location: index.php?page=register');
    exit;
}

if (!preg_match('/^[A-Za-z0-9._-]{3,50}$/', $username)) {
    $_SESSION['register_error'] = 'Nama pengguna harus 3-50 karakter dan hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung.';
    header('Location: index.php?page=register');
    exit;
}

if (strlen($className) > 50) {
    $_SESSION['register_error'] = 'Nama kelas maksimal 50 karakter.';
    header('Location: index.php?page=register');
    exit;
}

if (strlen($password) < 8) {
    $_SESSION['register_error'] = 'Kata sandi minimal 8 karakter.';
    header('Location: index.php?page=register');
    exit;
}

if ($password !== $passwordConfirmation) {
    $_SESSION['register_error'] = 'Konfirmasi kata sandi tidak sama.';
    header('Location: index.php?page=register');
    exit;
}

try {
    $pdo->beginTransaction();

    $roleStatement = $pdo->prepare("SELECT id FROM roles WHERE name = 'anggota' LIMIT 1");
    $roleStatement->execute();
    $roleId = $roleStatement->fetchColumn();
    if ($roleId === false) {
        throw new RuntimeException('Role anggota belum tersedia di database.');
    }

    $userStatement = $pdo->prepare(
        'INSERT INTO users (role_id, name, username, password_hash, status)
         VALUES (:role_id, :name, :username, :password_hash, \'aktif\')'
    );
    $userStatement->execute([
        'role_id' => (int) $roleId,
        'name' => $name,
        'username' => $username,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
    ]);
    $userId = (int) $pdo->lastInsertId();

    $memberStatement = $pdo->prepare(
        'INSERT INTO members (user_id, member_code, class_name, status)
         VALUES (:user_id, :member_code, :class_name, \'aktif\')'
    );
    $memberStatement->execute([
        'user_id' => $userId,
        'member_code' => 'AGT-' . strtoupper(bin2hex(random_bytes(4))),
        'class_name' => $className !== '' ? $className : null,
    ]);

    $pdo->commit();
    unset($_SESSION['register_error']);
    $_SESSION['register_success'] = 'Pendaftaran berhasil. Silakan masuk dengan akun baru.';
    header('Location: index.php?page=login');
    exit;
} catch (PDOException $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    if ($exception->getCode() === '23000') {
        $_SESSION['register_error'] = 'Nama pengguna sudah digunakan. Silakan pilih nama pengguna lain.';
    } else {
        error_log('Pendaftaran anggota gagal: ' . $exception->getMessage());
        $_SESSION['register_error'] = 'Pendaftaran belum dapat diproses. Periksa database lalu coba lagi.';
    }
    header('Location: index.php?page=register');
    exit;
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Pendaftaran anggota gagal: ' . $exception->getMessage());
    $_SESSION['register_error'] = 'Pendaftaran belum dapat diproses. Periksa database lalu coba lagi.';
    header('Location: index.php?page=register');
    exit;
}
