<?php 
require_once 'includes/config.php'; 
$user = requireRole($pdo, ['user']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Личный кабинет</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <h1>Личный кабинет</h1>
        <div class="card">
            <h3>Профиль</h3>
            <p><strong>Имя:</strong> <?= sanitize($user['name']) ?></p>
            <p><strong>Email:</strong> <?= sanitize($user['email']) ?></p>
            <p><strong>Телефон:</strong> <?= sanitize($user['phone'] ?? 'Не указан') ?></p>
            <p><strong>Роль:</strong> <?= ucfirst(sanitize($user['role'])) ?></p>
        </div>
        <a href="orders.php" class="btn">Мои заказы</a>
    </div>
</body>
</html>
