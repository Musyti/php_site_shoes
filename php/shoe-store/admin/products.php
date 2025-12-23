<?php 
require_once '../includes/config.php'; 
requireRole($pdo, ['admin', 'manager']);

if ($_POST && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $stmt = $pdo->prepare("INSERT INTO products (name, description, category, brand, price, color, material) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$_POST['name'], $_POST['description'], $_POST['category'], $_POST['brand'], $_POST['price'], $_POST['color'], $_POST['material']]);
        $productId = $pdo->lastInsertId();
        
        // Добавляем размеры
        foreach ($_POST['sizes'] as $sizeData) {
            $stmt = $pdo->prepare("INSERT INTO product_sizes (product_id, size, quantity) VALUES (?, ?, ?)");
            $stmt->execute([$productId, $sizeData['size'], $sizeData['quantity']]);
        }
        
        $_SESSION['message'] = 'Товар добавлен';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление товарами</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Управление товарами</h1>
        
        <?php if (isset($_SESSION['message'])): ?>
            <div style="color: green;"><?= $_SESSION['message'] ?></div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <form method="POST" style="max-width: 600px;">
            <input type="hidden" name="action" value="add">
            <div class="card">
                <h3>Добавить товар</h3>
                <input type="text" name="name" placeholder="Название" required style="width: 100%; margin-bottom: 1rem;">
                <textarea name="description" placeholder="Описание" style="width: 100%; margin-bottom: 1rem;"></textarea>
                <input type="text" name="category" placeholder="Категория" required style="width: 100%; margin-bottom: 1rem;">
                <input type="text" name="brand" placeholder="Бренд" required style="width: 100%; margin-bottom: 1rem;">
                <input type="number" name="price" placeholder="Цена" step="0.01" required style="width: 100%; margin-bottom: 1rem;">
                <input type="text" name="color" placeholder="Цвет" style="width: 100%; margin-bottom: 1rem;">
                <input type="text" name="material" placeholder="Материал" style="width: 100%; margin-bottom: 1rem;">
                
                <h4>Размеры (JSON: [{"size": 40, "quantity": 5}, ...])</h4>
                <textarea name="sizes" placeholder='[{"size": 40, "quantity": 5}, {"size": 41, "quantity": 3}]' required style="width: 100%; height: 100px;"></textarea>
                
                <button type="submit" class="btn mt-2">Добавить товар</button>
            </div>
        </form>
    </div>
    
    <script>
        document.querySelector('form').onsubmit = function(e) {
            try {
                const sizes = JSON.parse(this.sizes.value);
                const sizesField = document.createElement('input');
                sizesField.type = 'hidden';
                sizesField.name = 'sizes';
                sizesField.value = JSON.stringify(sizes);
                this.appendChild(sizesField);
            } catch (e) {
                alert('Неверный формат размеров');
                e.preventDefault();
            }
        };
    </script>
</body>
</html>
