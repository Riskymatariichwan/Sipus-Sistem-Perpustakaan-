<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';

$action = $_GET['action'] ?? '';
if ($action === 'login') {
    require __DIR__ . '/../actions/login.php';
    exit;
}
if ($action === 'register') {
    require __DIR__ . '/../actions/register.php';
    exit;
}
if ($action === 'library') {
    require __DIR__ . '/../actions/library.php';
    exit;
}
if ($action === 'catalog') {
    require __DIR__ . '/../actions/catalog.php';
    exit;
}
if ($action === 'logout') {
    require __DIR__ . '/../actions/logout.php';
    exit;
}

$page = $_GET['page'] ?? (empty($_SESSION['user']) ? 'home' : 'dashboard');
if ($page === 'login' && !empty($_SESSION['user'])) {
    header('Location: index.php?page=dashboard');
    exit;
}

if ($page === 'register' && !empty($_SESSION['user'])) {
    header('Location: index.php?page=dashboard');
    exit;
}

if ($page === 'login') {
    require __DIR__ . '/../views/login.php';
    exit;
}
if ($page === 'register') {
    require __DIR__ . '/../views/register.php';
    exit;
}
if ($page === 'home') {
    require __DIR__ . '/../views/home.php';
    exit;
}

if ($page === 'dashboard') {
    require_login();
    $rolePages = [
        'admin' => 'admin',
        'petugas' => 'staff',
        'anggota' => 'member',
    ];
    $page = $rolePages[$_SESSION['user']['role']] ?? '';
}

if ($page === 'admin') {
    require_role('admin');
} elseif ($page === 'staff') {
    require_role('petugas');
} elseif ($page === 'member') {
    require_role('anggota');
} else {
    http_response_code(404);
    exit('Halaman tidak ditemukan.');
}

require __DIR__ . '/../views/dashboard.php';
