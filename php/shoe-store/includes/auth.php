<?php
function registerUser($pdo, $name, $email, $phone, $password) {
    if (emailExists($pdo, $email)) {
        return ['success' => false, 'message' => 'Email уже зарегистрирован'];
    }
    
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
    
    try {
        $stmt->execute([$name, $email, $phone, $hashedPassword]);
        $userId = $pdo->lastInsertId();
        $_SESSION['user_id'] = $userId;
        return ['success' => true, 'message' => 'Регистрация успешна'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Ошибка регистрации'];
    }
}

function emailExists($pdo, $email) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetchColumn() > 0;
}

function loginUser($pdo, $email, $password) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND is_blocked = FALSE");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        // УБИРАЕМ вызов mergeCarts() - добавим позже
        return ['success' => true];
    }
    return ['success' => false, 'message' => 'Неверный email или пароль'];
}
?>

