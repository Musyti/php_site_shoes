<?php require_once 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог - Магазин обуви</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <h1>Каталог товаров</h1>
        <div class="filters">
            <select id="category" class="filter-select">
                <option value="">Все категории</option>
                <option value="мужская">Мужская</option>
                <option value="женская">Женская</option>
                <option value="детская">Детская</option>
            </select>
            <select id="brand" class="filter-select">
                <option value="">Все бренды</option>
                <option value="Nike">Nike</option>
                <option value="Adidas">Adidas</option>
                <option value="Puma">Puma</option>
            </select>
            <input type="number" id="min_price" placeholder="От" class="filter-select">
            <input type="number" id="max_price" placeholder="До" class="filter-select">
            <input type="text" id="search" placeholder="Поиск..." class="filter-select">
            <button onclick="app.applyFilters()" class="btn">Фильтровать</button>
        </div>
        <div class="product-grid" id="product-grid"></div>
    </div>

    <script src="assets/js/app.js"></script>
    <script>
        app.loadProducts();
    </script>
</body>
</html>
