<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../includes/config.php';
header('Content-Type: application/json');

try {
    // ПРОСТОЙ запрос БЕЗ сложных JOIN'ов
    $stmt = $pdo->query("
        SELECT p.*, 
               (SELECT image_url FROM product_images WHERE product_id = p.id AND is_main = 1 LIMIT 1) as main_image
        FROM products p 
        WHERE p.status = 'active'
        ORDER BY p.created_at DESC 
        LIMIT 20
    ");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Добавляем размеры для каждого товара
    foreach ($products as &$product) {
        $product['id'] = (int)$product['id'];
        $product['price'] = (float)$product['price'];
        
        // Получаем размеры
        $stmt = $pdo->prepare("SELECT size, quantity FROM product_sizes WHERE product_id = ? AND quantity > 0");
        $stmt->execute([$product['id']]);
        $product['sizes'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Изображение
        $product['images'] = [$product['main_image'] ?: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjI4MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZjBmMGYwIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxOCIgZmlsbD0iIzk5OTk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPk5FVE8gSVpPPC90ZXh0Pjwvc3ZnPg=='];
        
        // Если размеров нет - добавляем фиктивные
        if (empty($product['sizes'])) {
            $product['sizes'] = [
                ['size' => 42, 'quantity' => 5],
                ['size' => 43, 'quantity' => 3]
            ];
        }
    }
    
    echo json_encode($products);
    
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
