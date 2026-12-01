<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

$accounts = [
    ['Petugas Demo', 'petugas', 'petugas123', 'petugas'],
    ['Anggota Demo', 'anggota', 'anggota123', 'anggota'],
];

$pdo->beginTransaction();
try {
    $roleQuery = $pdo->prepare('SELECT id FROM roles WHERE name = :name');
    $insertUser = $pdo->prepare(
        'INSERT INTO users (role_id, name, username, password_hash, status)
         VALUES (:role_id, :name, :username, :password_hash, \'aktif\')'
    );
    $insertMember = $pdo->prepare(
        'INSERT INTO members (user_id, member_code, class_name, status)
         VALUES (:user_id, :member_code, :class_name, \'aktif\')'
    );

    foreach ($accounts as [$name, $username, $password, $role]) {
        $roleQuery->execute(['name' => $role]);
        $roleId = $roleQuery->fetchColumn();
        if (!$roleId) {
            throw new RuntimeException('Role ' . $role . ' belum tersedia. Jalankan database.sql.');
        }

        $insertUser->execute([
            'role_id' => $roleId,
            'name' => $name,
            'username' => $username,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);
        $userId = (int) $pdo->lastInsertId();

        if ($role === 'anggota') {
            $insertMember->execute([
                'user_id' => $userId,
                'member_code' => 'AGT-DEMO-001',
                'class_name' => 'XI',
            ]);
        }
    }
    $pdo->commit();
} catch (Throwable $exception) {
    $pdo->rollBack();
    throw $exception;
}

echo "Akun demo dibuat. Petugas: petugas / petugas123; anggota: anggota / anggota123.\n";
echo "Hapus file script ini atau ganti kata sandi demo sebelum dipakai bersama.\n";
