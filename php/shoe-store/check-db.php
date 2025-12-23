<?php
require_once __DIR__ . '/includes/config.php';

echo "<h2>Проверка БД:</h2>";
$stmt = $pdo->query("SELECT COUNT(*) as total FROM products WHERE status='active'");
echo "Товаров: " . $stmt->fetch()['total'] . "<br>";

$stmt = $pdo->query("SELECT * FROM products LIMIT 1");
$product = $stmt->fetch();
echo "Пример товара: " . ($product['name'] ?? 'НЕТ') . "<br>";

echo "<a href='index.php'>→ Главная</a>";
?>
