<?php
require_once __DIR__ . '/includes/config.php';

function addProduct($pdo, $data) {
    // Добавляем товар
    $stmt = $pdo->prepare("INSERT INTO products (name, description, category, brand, price, color, material, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'active')");
    $stmt->execute([$data['name'], $data['description'], $data['category'], $data['brand'], $data['price'], $data['color'], $data['material']]);
    $productId = $pdo->lastInsertId();
    
    // Добавляем главное изображение (placeholder)
    $stmt = $pdo->prepare("INSERT INTO product_images (product_id, image_url, is_main) VALUES (?, ?, TRUE)");
    $stmt->execute([$productId, $data['image']]);
    
    // Добавляем размеры
    foreach ($data['sizes'] as $size) {
        $stmt = $pdo->prepare("INSERT INTO product_sizes (product_id, size, quantity) VALUES (?, ?, ?)");
        $stmt->execute([$productId, $size['size'], $size['quantity']]);
    }
    
    echo "✅ Добавлен: " . $data['name'] . "<br>";
}

// 10 РЕАЛЬНЫХ ТОВАРОВ
$products = [
    [
        'name' => 'Nike Air Max 270',
        'description' => 'Кроссовки с воздушной подушкой для максимального комфорта',
        'category' => 'мужская',
        'brand' => 'Nike',
        'price' => 12999,
        'color' => 'Черный/Белый',
        'material' => 'Кожа+Mesh',
        'image' => 'assets/images/nike-air-max.jpg',
        'sizes' => [
            ['size' => 40, 'quantity' => 3],
            ['size' => 41, 'quantity' => 5],
            ['size' => 42, 'quantity' => 8],
            ['size' => 43, 'quantity' => 4],
            ['size' => 44, 'quantity' => 2]
        ]
    ],
    [
        'name' => 'Adidas Ultraboost 22',
        'description' => 'Беговые кроссовки с технологией Boost',
        'category' => 'мужская',
        'brand' => 'Adidas',
        'price' => 14999,
        'color' => 'Синий',
        'material' => 'Примит',
        'image' => 'assets/images/adidas-ultraboost.jpg',
        'sizes' => [
            ['size' => 41, 'quantity' => 4],
            ['size' => 42, 'quantity' => 6],
            ['size' => 43, 'quantity' => 7],
            ['size' => 44, 'quantity' => 3],
            ['size' => 45, 'quantity' => 2]
        ]
    ],
    [
        'name' => 'Кроссовки Converse Chuck 70',
        'description' => 'Классические высокие кроссовки на все случаи жизни',
        'category' => 'унисекс',
        'brand' => 'Converse',
        'price' => 6999,
        'color' => 'Белый',
        'material' => 'Ткань+Резина',
        'image' => 'assets/images/converse-chuck.jpg',
        'sizes' => [
            ['size' => 36, 'quantity' => 5],
            ['size' => 37, 'quantity' => 6],
            ['size' => 38, 'quantity' => 4],
            ['size' => 39, 'quantity' => 3]
        ]
    ],
    [
        'name' => 'Туфли-лодочки классика',
        'description' => 'Элегантные туфли на устойчивом каблуке 7 см',
        'category' => 'женская',
        'brand' => 'BelleBerry',
        'price' => 4999,
        'color' => 'Черный',
        'material' => 'Экокожа',
        'image' => 'assets/images/tufli-lodочки.jpg',
        'sizes' => [
            ['size' => 36, 'quantity' => 4],
            ['size' => 37, 'quantity' => 6],
            ['size' => 38, 'quantity' => 5],
            ['size' => 39, 'quantity' => 3]
        ]
    ],
    [
        'name' => 'Ботинки Timberland',
        'description' => 'Классические желтые ботинки из нубука',
        'category' => 'мужская',
        'brand' => 'Timberland',
        'price' => 18999,
        'color' => 'Желтый',
        'material' => 'Нубук',
        'image' => 'assets/images/timberland.jpg',
        'sizes' => [
            ['size' => 41, 'quantity' => 3],
            ['size' => 42, 'quantity' => 5],
            ['size' => 43, 'quantity' => 4],
            ['size' => 44, 'quantity' => 2]
        ]
    ],
    [
        'name' => 'Кроссовки Puma RS-X',
        'description' => 'Стильные кроссовки с массивной подошвой',
        'category' => 'женская',
        'brand' => 'Puma',
        'price' => 8999,
        'color' => 'Розовый',
        'material' => 'Экокожа+Mesh',
        'image' => 'assets/images/puma-rsx.jpg',
        'sizes' => [
            ['size' => 36, 'quantity' => 5],
            ['size' => 37, 'quantity' => 7],
            ['size' => 38, 'quantity' => 6],
            ['size' => 39, 'quantity' => 4]
        ]
    ],
    [
        'name' => 'Сапоги зимние утепленные',
        'description' => 'Теплые сапоги с натуральным мехом',
        'category' => 'женская',
        'brand' => 'TOFA',
        'price' => 7999,
        'color' => 'Коричневый',
        'material' => 'Замша+Мех',
        'image' => 'assets/images/sapogi-zimnie.jpg',
        'sizes' => [
            ['size' => 36, 'quantity' => 3],
            ['size' => 37, 'quantity' => 4],
            ['size' => 38, 'quantity' => 5],
            ['size' => 39, 'quantity' => 2]
        ]
    ],
    [
        'name' => 'Кеды Vans Old Skool',
        'description' => 'Классические кеды с полоской',
        'category' => 'унисекс',
        'brand' => 'Vans',
        'price' => 5999,
        'color' => 'Черный/Белый',
        'material' => 'Ткань+Кожа',
        'image' => 'assets/images/vans-oldskool.jpg',
        'sizes' => [
            ['size' => 36, 'quantity' => 6],
            ['size' => 37, 'quantity' => 5],
            ['size' => 38, 'quantity' => 4],
            ['size' => 39, 'quantity' => 3],
            ['size' => 40, 'quantity' => 2]
        ]
    ],
    [
        'name' => 'Ботинки мужские кожаные',
        'description' => 'Классические ботинки на шнуровке',
        'category' => 'мужская',
        'brand' => 'Zenden',
        'price' => 6999,
        'color' => 'Черный',
        'material' => 'Натуральная кожа',
        'image' => 'assets/images/botinki-muzhskie.jpg',
        'sizes' => [
            ['size' => 41, 'quantity' => 4],
            ['size' => 42, 'quantity' => 6],
            ['size' => 43, 'quantity' => 5],
            ['size' => 44, 'quantity' => 3]
        ]
    ],
    [
        'name' => 'Кроссовки детские',
        'description' => 'Яркие кроссовки для детей с подсветкой',
        'category' => 'детская',
        'brand' => 'Skechers',
        'price' => 3999,
        'color' => 'Мультиколор',
        'material' => 'Mesh+Резина',
        'image' => 'assets/images/krossovki-detskie.jpg',
        'sizes' => [
            ['size' => 30, 'quantity' => 5],
            ['size' => 31, 'quantity' => 6],
            ['size' => 32, 'quantity' => 4],
            ['size' => 33, 'quantity' => 3]
        ]
    ]
];

// Очищаем старые товары для теста
$pdo->exec("DELETE FROM product_sizes");
$pdo->exec("DELETE FROM product_images");
$pdo->exec("DELETE FROM products");

echo "<h2>Добавляем 10 товаров...</h2>";

foreach ($products as $product) {
    addProduct($pdo, $product);
}

echo "<br><h3>✅ Готово! Перейдите на <a href='index.php'>главную страницу</a></h3>";
?>
