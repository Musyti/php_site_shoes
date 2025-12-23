<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/cart.php';  // ВАЖНО: здесь есть processOrder

$user = getCurrentUser($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // создаём заказ
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total, status) VALUES (?, 0, 'new')");
    $stmt->execute([$user['id']]);
    $orderId = $pdo->lastInsertId();

    // переносим из корзины в заказ
    processOrder($pdo, $orderId, $user['id']);

    header('Location: orders.php');
    exit;
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Оформление заказа</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container" style="max-width: 600px;">
        <h1>Оформление заказа</h1>
        <form method="POST" class="card">
            <div style="margin-bottom: 1rem;">
                <label>Адрес доставки:</label>
                <textarea name="address" required style="width: 100%; height: 100px;"></textarea>
            </div>
            <div style="margin-bottom: 1rem;">
                <label>Способ оплаты:</label>
                <select name="payment_method" style="width: 100%;">
                    <option value="cash">Наличными при получении</option>
                    <option value="card">Картой онлайн</option>
                </select>
            </div>
            <div style="margin-bottom: 1rem;">
                <label>Сумма к оплате:</label>
                <input type="number" name="total_amount" step="0.01" readonly value="<?= $_POST['total_amount'] ?? 0 ?>">
            </div>
            <button type="submit" class="btn w-full">Оформить заказ</button>
        </form>
    </div>
</body>
</html>
