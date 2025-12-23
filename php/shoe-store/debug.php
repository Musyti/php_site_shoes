<?php
require_once __DIR__ . '/includes/config.php';

echo "<h2>Отладка корзин</h2>";

// текущий пользователь
$user      = getCurrentUser($pdo);
$cartId    = getCartId($pdo, $user);
echo "<!-- cart_id = $cartId -->";
$cartItems = getCartItems($pdo, $user);

var_dump('user', $user);

// все корзины
$stmt = $pdo->query("SELECT * FROM carts");
echo "<h3>carts</h3><pre>";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo "</pre>";

// все элементы корзин
$stmt = $pdo->query("
    SELECT ci.*, c.user_id, c.session_id 
    FROM cart_items ci 
    JOIN carts c ON ci.cart_id = c.id
");
echo "<h3>cart_items</h3><pre>";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo "</pre>";
