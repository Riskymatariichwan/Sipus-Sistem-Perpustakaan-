<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

$roleQuery = $pdo->prepare('SELECT id FROM roles WHERE name = :name LIMIT 1');
$roleQuery->execute(['name' => 'admin']);
$roleId = $roleQuery->fetchColumn();

if (!$roleId) {
    exit("Role admin belum ada. Jalankan migrations/002_add_admin_role.sql terlebih dahulu.\n");
}

$existing = $pdo->prepare('SELECT id FROM users WHERE username = :username LIMIT 1');
$existing->execute(['username' => 'admin']);
if ($existing->fetchColumn()) {
    exit("Akun admin sudah ada; tidak ada perubahan.\n");
}

$insert = $pdo->prepare(
    'INSERT INTO users (role_id, name, username, password_hash, status)
     VALUES (:role_id, :name, :username, :password_hash, \'aktif\')'
);
$insert->execute([
    'role_id' => $roleId,
    'name' => 'Admin Demo',
    'username' => 'admin',
    'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
]);

echo "Akun admin demo dibuat: admin / admin123. Ganti kata sandi setelah login.\n";
