<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/cart.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true) ?? [];
$id   = (int)($data['id'] ?? 0);
$qty  = (int)($data['quantity'] ?? 0);

if ($id <= 0) {
    echo json_encode(['success' => false]); exit;
}

if ($qty <= 0) {
    $stmt = $pdo->prepare("DELETE FROM cart_items WHERE id = ?");
    $stmt->execute([$id]);
} else {
    $stmt = $pdo->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
    $stmt->execute([$qty, $id]);
}

echo json_encode(['success' => true]);
