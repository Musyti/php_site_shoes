<?php 
require_once '../includes/config.php'; 
requireRole($pdo, ['admin', 'manager']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ панель</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Админ панель</h1>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="products.php" class="btn">Управление товарами</a>
            <?php if (getCurrentUser($pdo)['role'] == 'admin'): ?>
                <a href="users.php" class="btn">Управление пользователями</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
