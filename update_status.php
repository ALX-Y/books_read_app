<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/db.php';

$pdo = get_pdo();
$id = get_int_from_query('id');
$status = isset($_GET['status']) ? (string)$_GET['status'] : null;
if ($id === null || $status === null) {
    http_response_code(400);
    exit('Некорректный запрос: отсутствуют параметры.');
}

$allowed = ['не выполнена', 'выполнена'];
if (!in_array($status, $allowed, true)) {
    http_response_code(400);
    exit('Недопустимый статус.');
}

$stmt = $pdo->prepare('UPDATE books_read SET status = :status WHERE id = :id');
$stmt->execute([':status' => $status, ':id' => $id]);

header('Location: index.php');
exit;


