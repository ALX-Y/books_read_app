<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/db.php';

$pdo = get_pdo();
$id = get_int_from_query('id');
if ($id === null) {
    http_response_code(400);
    exit('Некорректный запрос: не указан id.');
}

$stmt = $pdo->prepare('SELECT * FROM books_read WHERE id = :id');
$stmt->execute([':id' => $id]);
$book = $stmt->fetch();
if (!$book) {
    http_response_code(404);
    exit('Книга не найдена.');
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim((string)($_POST['title'] ?? ''));
    $author = trim((string)($_POST['author'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));
    $ratingRaw = trim((string)($_POST['rating'] ?? ''));
    $rating = $ratingRaw === '' ? null : filter_var($ratingRaw, FILTER_VALIDATE_INT);

    if ($title === '' || mb_strlen($title) > 255) {
        $errors[] = 'Укажите корректное название (1-255 символов).';
    }
    if ($author === '' || mb_strlen($author) > 255) {
        $errors[] = 'Укажите корректного автора (1-255 символов).';
    }
    if ($rating !== null && ($rating < 0 || $rating > 10)) {
        $errors[] = 'Оценка должна быть от 0 до 10 или пусто.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('UPDATE books_read SET title = :title, author = :author, description = :description, rating = :rating WHERE id = :id');
        $stmt->execute([
            ':title' => $title,
            ':author' => $author,
            ':description' => $description !== '' ? $description : null,
            ':rating' => $rating,
            ':id' => $id,
        ]);
        header('Location: index.php');
        exit;
    }
}

?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Редактировать книгу</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h1 class="h3 mb-3">Редактировать книгу</h1>

    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" novalidate>
        <div class="mb-3">
            <label class="form-label">Название</label>
            <input type="text" name="title" class="form-control" maxlength="255" required value="<?= e($_POST['title'] ?? $book['title']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Автор</label>
            <input type="text" name="author" class="form-control" maxlength="255" required value="<?= e($_POST['author'] ?? $book['author']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Описание</label>
            <textarea name="description" class="form-control" rows="4"><?= e($_POST['description'] ?? (string)$book['description']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Оценка (0-10)</label>
            <input type="number" name="rating" min="0" max="10" class="form-control" value="<?= e($_POST['rating'] ?? ($book['rating'] !== null ? (string)$book['rating'] : '')) ?>">
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">Сохранить</button>
            <a class="btn btn-secondary" href="index.php">Отмена</a>
        </div>
    </form>
</div>
</body>
</html>


