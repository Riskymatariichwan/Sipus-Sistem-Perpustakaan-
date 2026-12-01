<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
require_role('anggota');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$q = trim((string) ($_GET['q'] ?? ''));
$category = max(0, (int) ($_GET['category'] ?? 0));
$sql = "SELECT b.id,b.title,b.author,b.publisher,b.stock_available,c.name category,r.rack_code
        FROM books b JOIN categories c ON c.id=b.category_id JOIN racks r ON r.id=b.rack_id
        WHERE b.status='aktif' AND (?=0 OR b.category_id=?)
          AND (?='' OR b.title LIKE ? OR b.author LIKE ?)
        ORDER BY b.title LIMIT 100";
$statement = $pdo->prepare($sql);
$like = '%' . $q . '%';
$statement->execute([$category, $category, $q, $like, $like]);
echo json_encode(['books' => $statement->fetchAll(), 'csrf' => csrf_token()], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
