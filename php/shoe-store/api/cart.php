<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/cart.php';

header('Content-Type: application/json');

$data   = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $data['action'] ?? null;
$items  = $data['items']  ?? [];

$user   = getCurrentUser($pdo);

// один cart_id для текущего пользователя/гостя
$cartId = getCartId($pdo, $user);

if ($action === 'sync') {
    // очищаем текущие позиции корзины
    $stmt = $pdo->prepare("DELETE FROM cart_items WHERE cart_id = ?");
    $stmt->execute([$cartId]);

    foreach ($items as $item) {
        $productId = (int)$item['product_id'];
        $size      = (float)$item['size'];
        $quantity  = (int)$item['quantity'];

        if ($quantity <= 0) {
            continue;
        }

        // ищем size_id по товару и размеру
        $stmt = $pdo->prepare("SELECT id FROM product_sizes WHERE product_id = ? AND size = ?");
        $stmt->execute([$productId, $size]);
        $sizeId = $stmt->fetchColumn();
        if (!$sizeId) {
            continue;
        }

        // ВОТ ЗДЕСЬ ВСТАВКА В cart_items
        $stmt = $pdo->prepare("
            INSERT INTO cart_items (cart_id, product_id, size_id, quantity)
            VALUES (?, ?, ?, ?)
        ");
        file_put_contents(__DIR__.'/log_cart.txt', "insert cart_id=$cartId product=$productId size=$sizeId qty=$quantity\n", FILE_APPEND);

        $stmt->execute([$cartId, $productId, $sizeId, $quantity]);
    }

    echo json_encode(['success' => true]);
    exit;
}
else {
    // для отладки:
    file_put_contents('log.txt', "action=".var_export($action, true).PHP_EOL, FILE_APPEND);
}

echo json_encode(['success' => false, 'message' => 'Некорректное действие']);
