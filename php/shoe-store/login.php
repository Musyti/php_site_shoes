<?php 
require_once 'includes/config.php'; 
require_once 'includes/auth.php';

if ($_POST) {
    $result = loginUser($pdo, $_POST['email'], $_POST['password']);
    if ($result['success']) {
        header('Location: index.php');
        require_once __DIR__ . '/includes/cart.php';
        mergeCarts($pdo, $user['id']);

        exit;
    }
    $error = $result['message'];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container" style="max-width: 400px; margin-top: 5rem;">
        <div class="card">
            <h2>Вход в аккаунт</h2>
            <?php if (isset($error)): ?>
                <div style="color: red; margin-bottom: 1rem;"><?= $error ?></div>
            <?php endif; ?>
            <form method="POST">
                <div style="margin-bottom: 1rem;">
                    <label>Email:</label>
                    <input type="email" name="email" required class="w-full" style="width: 100%;">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label>Пароль:</label>
                    <input type="password" name="password" required class="w-full" style="width: 100%;">
                </div>
                <button type="submit" class="btn w-full">Войти</button>
            </form>
            <p style="margin-top: 1rem; text-align: center;">
                Нет аккаунта? <a href="register.php">Зарегистрироваться</a>
            </p>
        </div>
    </div>
</body>
</html>
