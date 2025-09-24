<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/db.php';

$pdo = get_pdo();
$id = get_int_from_query('id');
if ($id === null) {
    http_response_code(400);
    exit('Некорректный запрос: не указан id.');
}

$stmt = $pdo->prepare('DELETE FROM books_read WHERE id = :id');
$stmt->execute([':id' => $id]);

header('Location: index.php');
exit;


