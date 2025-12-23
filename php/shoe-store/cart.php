<?php 
require_once 'includes/config.php'; 
require_once 'includes/cart.php';

$user = getCurrentUser($pdo);
$cartItems = getCartItems($pdo, $user);
$total = calculateCartTotal($pdo, $cartItems);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Корзина</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="cart-page">
    <div class="container">
        <h1>Корзина</h1>
        <?php if (empty($cartItems)): ?>
            <p>Корзина пуста</p>
        <?php else: ?>
            <div class="card">
                <?php foreach ($cartItems as $item): ?>
                    <div style="display: flex; gap: 1rem; margin-bottom: 1rem; align-items: center;">
                        <img src="assets/images/placeholder.jpg" style="width: 80px; height: 80px; object-fit: cover;">
                        <div style="flex: 1;">
                            <h4><?= sanitize($item['name']) ?></h4>
                            <p>Размер: <?= $item['size'] ?></p>
                            <p>Цена: <?= $item['price'] ?> ₽</p>
                        </div>
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <button onclick="updateCart(<?= $item['id'] ?>, <?= $item['quantity'] - 1 ?>)">-</button>
                            <span><?= $item['quantity'] ?></span>
                            <button onclick="updateCart(<?= $item['id'] ?>, <?= $item['quantity'] + 1 ?>)">+</button>
                            <span><?= number_format($item['price'] * $item['quantity'], 2) ?> ₽</span>
                        </div>
                    </div>
                <?php endforeach; ?>
                <hr>
                <h3>Итого: <?= number_format($total, 2) ?> ₽</h3>
                <?php if ($user): ?>
                    <a href="checkout.php" class="btn">Оформить заказ</a>
                <?php else: ?>
                    <p><a href="login.php">Войдите</a> для оформления заказа</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
                </div>
                
    <script>
async function updateCart(itemId, newQty) {
    if (newQty < 0) newQty = 0;

    const response = await fetch('api/cart-update.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: itemId, quantity: newQty })
    });

    const result = await response.json();
    if (result.success) {
        location.reload();
    } else {
        alert('Не удалось обновить корзину');
    }
}
</script>

</body>
</html>
