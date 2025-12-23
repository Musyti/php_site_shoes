<?php 
require_once 'includes/config.php'; 
require_once 'includes/auth.php';

if ($_POST) {
    $result = registerUser($pdo, $_POST['name'], $_POST['email'], $_POST['phone'], $_POST['password']);
    if ($result['success']) {
        $loginResult = loginUser($pdo, $_POST['email'], $_POST['password']);
        header('Location: index.php');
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
    <title>Регистрация</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container" style="max-width: 400px; margin-top: 5rem;">
        <div class="card">
            <h2>Регистрация</h2>
            <?php if (isset($error)): ?>
                <div style="color: red; margin-bottom: 1rem;"><?= $error ?></div>
            <?php endif; ?>
            <form method="POST">
                <div style="margin-bottom: 1rem;">
                    <label>Имя:</label>
                    <input type="text" name="name" required style="width: 100%;">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label>Email:</label>
                    <input type="email" name="email" required style="width: 100%;">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label>Телефон:</label>
                    <input type="tel" name="phone" style="width: 100%;">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label>Пароль:</label>
                    <input type="password" name="password" required style="width: 100%;">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label>Подтвердите пароль:</label>
                    <input type="password" name="confirm_password" required style="width: 100%;">
                </div>
                <button type="submit" class="btn w-full">Зарегистрироваться</button>
            </form>
            <p style="margin-top: 1rem; text-align: center;">
                Уже есть аккаунт? <a href="login.php">Войти</a>
            </p>
        </div>
    </div>
    <script>
        document.querySelector('form').onsubmit = function() {
            if (this.password.value !== this.confirm_password.value) {
                alert('Пароли не совпадают');
                return false;
            }
        };
    </script>
</body>
</html>
