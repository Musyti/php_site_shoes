<?php
function getCartId($pdo, $user = null) {
    if ($user) {
        // корзина для авторизованного
        $stmt = $pdo->prepare("SELECT id FROM carts WHERE user_id = ?");
        $stmt->execute([$user['id']]);
        if ($cart = $stmt->fetch(PDO::FETCH_ASSOC)) {
            return (int)$cart['id'];
        }
        $stmt = $pdo->prepare("INSERT INTO carts (user_id) VALUES (?)");
        $stmt->execute([$user['id']]);
        return (int)$pdo->lastInsertId();
    }

    // корзина для гостя по session_id
    $sessionId = session_id();
    $stmt = $pdo->prepare("SELECT id FROM carts WHERE session_id = ?");
    $stmt->execute([$sessionId]);
    if ($cart = $stmt->fetch(PDO::FETCH_ASSOC)) {
        return (int)$cart['id'];
    }
    $stmt = $pdo->prepare("INSERT INTO carts (session_id) VALUES (?)");
    $stmt->execute([$sessionId]);
    return (int)$pdo->lastInsertId();
}


function getCartItems($pdo, $user = null) {
    $cartId = getCartId($pdo, $user);
    $stmt = $pdo->prepare("
        SELECT ci.id,
               ci.quantity,
               p.name,
               p.price,
               ps.size
        FROM cart_items ci
        JOIN products      p  ON ci.product_id = p.id
        JOIN product_sizes ps ON ci.size_id    = ps.id
        WHERE ci.cart_id = ?
    ");
    $stmt->execute([$cartId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}



function calculateCartTotal($pdo, $items) {
    $total = 0;
    foreach ($items as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

function mergeCarts($pdo, $userId) {
    $sessionCartId = session_id();
    $stmt = $pdo->prepare("SELECT id FROM carts WHERE session_id = ?");
    $stmt->execute([$sessionCartId]);
    $sessionCart = $stmt->fetch();
    
    if ($sessionCart) {
        $userCartId = getCartId($pdo, ['id' => $userId]);
        // Переносим товары из сессионной корзины
        $stmt = $pdo->prepare("
            INSERT INTO cart_items (cart_id, product_id, size_id, quantity)
            SELECT ?, product_id, size_id, quantity FROM cart_items WHERE cart_id = ?
        ");
        $stmt->execute([$userCartId, $sessionCart['id']]);
        // Удаляем старую корзину
        $stmt = $pdo->prepare("DELETE FROM carts WHERE id = ?");
        $stmt->execute([$sessionCart['id']]);
    }
}

function processOrder($pdo, $orderId, $userId) {
    $cartId = getCartId($pdo, ['id' => $userId]);
    
    $stmt = $pdo->prepare("
        SELECT ci.*, p.name, ps.size 
        FROM cart_items ci 
        JOIN products p ON ci.product_id = p.id 
        JOIN product_sizes ps ON ci.size_id = ps.id 
        WHERE ci.cart_id = ?
    ");
    $stmt->execute([$cartId]);
    $items = $stmt->fetchAll();
    
    foreach ($items as $item) {
        // Списываем со склада
        $stmt = $pdo->prepare("UPDATE product_sizes SET quantity = quantity - ? WHERE id = ?");
        $stmt->execute([$item['quantity'], $item['size_id']]);
        
        // Добавляем в заказ
        $stmt = $pdo->prepare("
            INSERT INTO order_items (order_id, product_id, size_id, quantity, price) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$orderId, $item['product_id'], $item['size_id'], $item['quantity'], $item['price']]);
    }
    
    // Очищаем корзину
    $stmt = $pdo->prepare("DELETE FROM cart_items WHERE cart_id = ?");
    $stmt->execute([$cartId]);
}
?>
