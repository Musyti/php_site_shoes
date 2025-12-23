<?php
session_start();
require 'db.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';
$userId = $_SESSION['user_id'] ?? null;

if ($action === 'add_to_cart' && $userId) {
    $data = json_decode(file_get_contents('php://input'), true);
    // Найти или создать корзину
    $stmt = $db->prepare("SELECT id FROM carts WHERE user_id = ?");
    $stmt->execute([$userId]);
    $cart = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$cart) {
        $db->prepare("INSERT INTO carts (user_id) VALUES (?)")->execute([$userId]);
        $cartId = $db->lastInsertId();
    } else {
        $cartId = $cart['id'];
    }
    // Добавить товар
    $stmt = $db->prepare("SELECT id FROM product_sizes WHERE product_id = ? AND size = ?");
    $stmt->execute([$data['product_id'], $data['size']]);
    $sizeId = $stmt->fetch(PDO::FETCH_ASSOC)['id'];
    $db->prepare("INSERT INTO cart_items (cart_id, product_id, size_id, quantity) VALUES (?, ?, ?, ?)")
        ->execute([$cartId, $data['product_id'], $sizeId, $data['quantity']]);
    echo json_encode(['success' => true]);
} elseif ($action === 'update_cart') {
    $data = json_decode(file_get_contents('php://input'), true);
    $db->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?")->execute([$data['quantity'], $data['item_id']]);
    echo json_encode(['success' => true]);
} elseif ($action === 'remove_from_cart') {
    $data = json_decode(file_get_contents('php://input'), true);
    $db->prepare("DELETE FROM cart_items WHERE id = ?")->execute([$data['item_id']]);
    echo json_encode(['success' => true]);
}
?>