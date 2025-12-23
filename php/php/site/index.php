<?php
session_start();
require 'db.php';

// Простая проверка роли
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Магазин обуви</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Магазин обуви</h1>
        <nav>
            <a href="catalog.php">Каталог</a>
            <a href="cart.php">Корзина</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="admin.php">Админ</a> (если админ)
                <a href="logout.php">Выход</a>
            <?php else: ?>
                <a href="login.php">Войти</a>
                <a href="register.php">Регистрация</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>
        <h2>Добро пожаловать!</h2>
        <p>Популярные товары:</p>
        <?php
        $stmt = $db->query("SELECT * FROM products LIMIT 2");
        while ($product = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <div class="product">
                <h3><?php echo $product['name']; ?></h3>
                <p><?php echo $product['price']; ?> руб.</p>
                <a href="catalog.php">Посмотреть</a>
            </div>
        <?php endwhile; ?>
    </main>
    <script src="script.js"></script>
</body>
</html>