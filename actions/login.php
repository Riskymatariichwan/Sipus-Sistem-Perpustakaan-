<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_is_valid($_POST['csrf_token'] ?? null)) {
    http_response_code(400);
    exit('Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
}

$username = trim((string) ($_POST['username'] ?? ''));
$password = (string) ($_POST['password'] ?? '');

if ($username === '' || $password === '' || strlen($username) > 50) {
    $_SESSION['login_error'] = 'Nama pengguna dan kata sandi wajib diisi.';
    header('Location: index.php?page=login');
    exit;
}

$statement = $pdo->prepare(
    'SELECT u.id, u.name, u.username, u.password_hash, r.name AS role
     FROM users u
     JOIN roles r ON r.id = u.role_id
     WHERE u.username = :username AND u.status = \'aktif\'
     LIMIT 1'
);
$statement->execute(['username' => $username]);
$user = $statement->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    $_SESSION['login_error'] = 'Nama pengguna atau kata sandi tidak sesuai.';
    header('Location: index.php?page=login');
    exit;
}

session_regenerate_id(true);
unset($_SESSION['login_error']);
$_SESSION['user'] = [
    'id' => (int) $user['id'],
    'name' => $user['name'],
    'username' => $user['username'],
    'role' => $user['role'],
];

header('Location: index.php?page=dashboard');
exit;
