<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require 'config.php';
$stmt = $pdo->query("SELECT * FROM plants ORDER BY created_at DESC");
$plants = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Учёт растений в саду</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="style.css" />
</head>

<body class="container mt-4">
    <h1>Учёт растений в саду</h1>

    <a href="add.php" class="btn btn-success mb-3">Добавить растение 🍃</a>

    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>Название</th>
                <th>График полива</th>
                <th>Последний полив</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($plants as $plant) : ?>
                <tr>
                    <td><?= htmlspecialchars($plant['name']) ?></td>
                    <td><?= htmlspecialchars($plant['watering_schedule']) ?></td>
                    <td><?= htmlspecialchars($plant['last_watered']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $plant['id'] ?>" class="btn btn-primary btn-sm">Редактировать</a>
                        <a href="delete.php?id=<?= $plant['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Удалить?')">Удалить</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>