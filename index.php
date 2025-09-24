<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/db.php';

$pdo = get_pdo();


$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 20;
$offset = ($page - 1) * $limit;

$total = (int)$pdo->query('SELECT COUNT(*) FROM books_read')->fetchColumn();

$stmt = $pdo->prepare('SELECT * FROM books_read ORDER BY created_at DESC LIMIT :limit OFFSET :offset');
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$books = $stmt->fetchAll();

function status_badge(string $status): string {
    $class = $status === 'выполнена' ? 'bg-success' : 'bg-secondary';
    return '<span class="badge ' . $class . '">' . e($status) . '</span>';
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Журнал прочитанных книг</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Журнал прочитанных книг</h1>
        <a class="btn btn-primary" href="add.php">Добавить книгу</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Автор</th>
                <th>Оценка</th>
                <th>Статус</th>
                <th>Создано</th>
                <th class="text-end">Действия</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($books as $book): ?>
                <tr>
                    <td><?= (int)$book['id'] ?></td>
                    <td><?= e($book['title']) ?></td>
                    <td><?= e($book['author']) ?></td>
                    <td><?= e($book['rating'] !== null ? (string)$book['rating'] : '') ?></td>
                    <td><?= status_badge($book['status']) ?></td>
                    <td><?= e($book['created_at']) ?></td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-secondary" href="edit.php?id=<?= (int)$book['id'] ?>">Редактировать</a>
                        <a class="btn btn-sm btn-outline-danger" href="delete.php?id=<?= (int)$book['id'] ?>" onclick="return confirm('Удалить запись?');">Удалить</a>
                        <?php if ($book['status'] !== 'выполнена'): ?>
                            <a class="btn btn-sm btn-success" href="update_status.php?id=<?= (int)$book['id'] ?>&status=выполнена">Отметить прочитанной</a>
                        <?php else: ?>
                            <a class="btn btn-sm btn-secondary" href="update_status.php?id=<?= (int)$book['id'] ?>&status=не выполнена">Снять отметку</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php $pages = (int)ceil($total / $limit); if ($pages > 1): ?>
        <nav>
            <ul class="pagination">
                <?php for ($i = 1; $i <= $pages; $i++): ?>
                    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>
</body>
</html>


