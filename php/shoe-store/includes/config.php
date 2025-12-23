<?php
session_start();
require_once __DIR__ . '/database.php';

$db = new Database();
$pdo = $db->getConnection();

function getCurrentUser($pdo) {
    if (isset($_SESSION['user_id'])) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND is_blocked = FALSE");
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    return null;
}

function requireRole($pdo, $roles) {
    $user = getCurrentUser($pdo);
    if (!$user || !in_array($user['role'], (array)$roles)) {
        header('Location: login.php');
        exit;
    }
    return $user;
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}
?>
