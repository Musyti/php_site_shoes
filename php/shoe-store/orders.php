<?php 
require_once 'includes/config.php'; 
$user = requireRole($pdo, ['user']);

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user['id']]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мои заказы</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <h1>Мои заказы</h1>
        <?php foreach ($orders as $order): ?>
            <div class="card">
                <h3>Заказ #<?= $order['id'] ?></h3>
                <p><strong>Сумма:</strong> <?= number_format($order['total_amount'], 2) ?> ₽</p>
                <p><strong>Статус:</strong> <?= ucfirst($order['status']) ?></p>
                <p><strong>Дата:</strong> <?= $order['created_at'] ?></p>
                <?php if ($order['shipping_address']): ?>
                    <p><strong>Адрес:</strong> <?= sanitize($order['shipping_address']) ?></p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
