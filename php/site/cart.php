<?php
session_start();
require 'db.php';
$userId = $_SESSION['user_id'] ?? null;
$cartItems = [];
if ($userId) {
    $stmt = $db->prepare("SELECT ci.*, p.name, ps.size FROM cart_items ci JOIN products p ON ci.product_id = p.id JOIN product_sizes ps ON ci.size_id = ps.id WHERE ci.cart_id = (SELECT id FROM carts WHERE user_id = ?)");
    $stmt->execute([$userId]);
    $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Корзина</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><h1>Корзина</h1> <a href="index.php">Главная</a></header>
    <main>
        <div id="cart-container">
            <?php foreach ($cartItems as $item): ?>
                <div class="cart-item">
                    <p><?php echo $item['name']; ?> (размер <?php echo $item['size']; ?>)</p>
                    <input type="number" value="<?php echo $item['quantity']; ?>" onchange="updateQuantity(<?php echo $item['id']; ?>, this.value)">
                    <button onclick="removeFromCart(<?php echo $item['id']; ?>)">Удалить</button>
                </div>
            <?php endforeach; ?>
        </div>
        <p id="cart-total">Итого: 0 руб.</p>
        <button onclick="checkout()">Оформить</button>
    </main>
    <script src="script.js"></script>
</body>
</html>