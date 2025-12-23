<?php
session_start();
require 'db.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Каталог</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><h1>Каталог</h1> <a href="index.php">Главная</a></header>
    <main>
        <div id="filters">
            <input id="search" placeholder="Поиск">
            <button id="search-btn">Искать</button>
        </div>
        <div id="catalog-container">
            <?php
            $stmt = $db->query("SELECT p.*, GROUP_CONCAT(ps.size || ' (' || ps.quantity || ')') as sizes FROM products p LEFT JOIN product_sizes ps ON p.id = ps.product_id GROUP BY p.id");
            while ($product = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                <div class="product-card">
                    <h3><?php echo $product['name']; ?></h3>
                    <p><?php echo $product['price']; ?> руб.</p>
                    <select id="size-<?php echo $product['id']; ?>">
                        <?php $sizes = explode(',', $product['sizes']); foreach ($sizes as $size): ?>
                            <option><?php echo $size; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button onclick="addToCart(<?php echo $product['id']; ?>)">В корзину</button>
                </div>
            <?php endwhile; ?>
        </div>
    </main>
    <script src="script.js"></script>
</body>
</html>