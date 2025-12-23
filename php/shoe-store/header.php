<?php
$user = getCurrentUser($pdo);

// считаем количество товаров в корзине
require_once __DIR__ . '/cart.php';
$cartItems = getCartItems($pdo, $user);
$cartCount = array_sum(array_column($cartItems, 'quantity'));
?>
<header>
    <nav>
        <div class="logo">👟 LUXE Shoes</div>
        <ul class="nav-links">
            <li><a href="index.php"   class="nav-link">Главная</a></li>
            <li><a href="catalog.php" class="nav-link">Каталог</a></li>
            <?php if ($user): ?>
                <li><a href="orders.php"  class="nav-link">Заказы</a></li>
                <li><a href="profile.php" class="nav-link"><?= sanitize($user['name']) ?></a></li>
                <?php if (in_array($user['role'], ['admin','manager'])): ?>
                    <li><a href="admin/dashboard.php" class="nav-link">Admin</a></li>
                <?php endif; ?>
                <!-- Кнопка выхода, как просил -->
                <li><a href="logout.php" class="nav-link">Выход</a></li>
            <?php else: ?>
                <li><a href="login.php"    class="nav-link">Войти</a></li>
                <li><a href="register.php" class="nav-link">Регистрация</a></li>
            <?php endif; ?>
            <li>
                <a href="cart.php" class="nav-link cart-icon">
                    <i class="fas fa-shopping-bag"></i>
                    <span class="cart-count"><?= $cartCount ?: 0 ?></span>
                </a>
            </li>
        </ul>
    </nav>
</header>
