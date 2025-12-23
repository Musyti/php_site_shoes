<?php
session_start();
require 'db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Доступ запрещён");
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stmt = $db->prepare("INSERT INTO products (name, price) VALUES (?, ?)");
    $stmt->execute([$name, $price]);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><h1>Панель админа</h1> <a href="index.php">Главная</a></header>
    <main>
        <h2>Добавить товар</h2>
        <form method="post">
            <input name="name" placeholder="Название" required>
            <input name="price" type="number" placeholder="Цена" required>
            <button type="submit" name="add_product">Добавить</button>
        </form>
        <h2>Товары</h2>
        <?php
        $stmt = $db->query("SELECT * FROM products");
        while ($product = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <p><?php echo $product['name']; ?> - <?php echo $product['price']; ?> руб.</p>
        <?php endwhile; ?>
    </main>
</body>
</html>