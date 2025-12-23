<?php require_once __DIR__ . '/includes/config.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta name="user-id" content="<?= $user['id'] ?? '' ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PREMIUM Магазин Обуви</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <body data-user-id="<?= $user['id'] ?? '' ?>">
    <!-- HEADER будет в header.php, но для index.php делаем hero -->
    <header>
        <nav>
            <div class="logo">👟 LUXE Shoes</div>
            <ul class="nav-links">
                <li><a href="#catalog" class="nav-link">Каталог</a></li>
                <li><a href="#new" class="nav-link">Новинки</a></li>
                <?php if ($user = getCurrentUser($pdo)): ?>
                    <li><a href="profile.php" class="nav-link"><?= sanitize($user['name']) ?></a></li>
                    <?php if (in_array($user['role'], ['admin', 'manager'])): ?>
                        <li><a href="admin/dashboard.php" class="nav-link">Admin</a></li>
                    <?php endif; ?>
                <?php else: ?>
                    <li><a href="login.php" class="nav-link">Войти</a></li>
                <?php endif; ?>
                <li><a href="cart.php" class="nav-link cart-icon">
                    <i class="fas fa-shopping-bag"></i>
                    <span class="cart-count">0</span>
                </a></li>
            </ul>
        </nav>
    </header>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-content">
            <h1>Лучшая обувь<br>премиум класса</h1>
            <p>Коллекция от ведущих брендов мира. Nike, Adidas, Timberland и эксклюзивные модели</p>
            <a href="#catalog" class="cta-button">
                <i class="fas fa-shoe-prints"></i>
                Выбрать обувь
            </a>
        </div>
    </section>

    <div class="container">
        <section id="catalog">
            <div class="filters">
                <div class="filter-group">
                    <label>Категория</label>
                    <select id="category">
                        <option value="">Все категории</option>
                        <option value="мужская">Мужская</option>
                        <option value="женская">Женская</option>
                        <option value="детская">Детская</option>
                        <option value="унисекс">Унисекс</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Бренд</label>
                    <select id="brand">
                        <option value="">Все бренды</option>
                        <option value="Nike">Nike</option>
                        <option value="Adidas">Adidas</option>
                        <option value="Puma">Puma</option>
                        <option value="Timberland">Timberland</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Цена от</label>
                    <input type="number" id="min_price" placeholder="0">
                </div>
                <div class="filter-group">
                    <label>Цена до</label>
                    <input type="number" id="max_price" placeholder="20000">
                </div>
                <button class="filter-btn" onclick="app.applyFilters()">
                    <i class="fas fa-search"></i> Применить фильтры
                </button>
            </div>
            
            <div class="product-grid" id="product-grid">
                <div class="loading">Загрузка...</div>
            </div>
        </section>
    </div>

    <script src="assets/js/app.js"></script>
    <script>
        window.app = new ShoeStoreApp();
        app.loadProducts();
    </script>
</body>
</html>
