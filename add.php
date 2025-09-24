<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $watering_schedule = htmlspecialchars($_POST['watering_schedule']);
    $last_watered = $_POST['last_watered'];

    $stmt = $pdo->prepare("INSERT INTO plants (name, watering_schedule, last_watered) VALUES (?, ?, ?)");
    $stmt->execute([$name, $watering_schedule, $last_watered]);

    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Добавить растение</title>
    <link rel="stylesheet" href="style.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body>
    <div class="form-container shadow-sm">
        <h2>Добавить растение</h2>
        <form method="post" novalidate>
            <div class="mb-3">
                <label for="name" class="form-label">Название растения</label>
                <input type="text" name="name" id="name" class="form-control" required />
            </div>
            <div class="mb-3">
                <label for="watering_schedule" class="form-label">График полива</label>
                <input type="text" name="watering_schedule" id="watering_schedule" class="form-control" />
            </div>
            <div class="mb-3">
                <label for="last_watered" class="form-label">Дата последнего полива</label>
                <input type="date" name="last_watered" id="last_watered" class="form-control" />
            </div>
            <button type="submit" class="btn btn-success">Добавить</button>
        </form>
        <a href="index.php" class="back-link">← Назад к списку</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>