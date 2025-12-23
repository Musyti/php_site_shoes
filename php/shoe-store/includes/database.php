<?php
class Database {
    private $db;
    
    public function __construct() {
        $dbPath = __DIR__ . '/../database.sqlite';
        $this->db = new PDO('sqlite:' . $dbPath);
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->createTables();
    }
    
    private function createTables() {
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                email TEXT UNIQUE NOT NULL,
                password TEXT NOT NULL,
                name TEXT NOT NULL,
                phone TEXT,
                role TEXT DEFAULT 'user',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                is_blocked BOOLEAN DEFAULT FALSE
            )
        ");
        
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS products (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                description TEXT,
                category TEXT,
                brand TEXT,
                price REAL NOT NULL,
                color TEXT,
                material TEXT,
                status TEXT DEFAULT 'active',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");
        
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS product_sizes (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                product_id INTEGER NOT NULL,
                size REAL NOT NULL,
                quantity INTEGER DEFAULT 0,
                FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
            )
        ");
        
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS product_images (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                product_id INTEGER NOT NULL,
                image_url TEXT NOT NULL,
                is_main BOOLEAN DEFAULT FALSE,
                FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
            )
        ");
        
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS carts (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER,
                session_id TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )
        ");
        
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS cart_items (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                cart_id INTEGER NOT NULL,
                product_id INTEGER NOT NULL,
                size_id INTEGER NOT NULL,
                quantity INTEGER NOT NULL,
                FOREIGN KEY (cart_id) REFERENCES carts(id) ON DELETE CASCADE,
                FOREIGN KEY (product_id) REFERENCES products(id),
                FOREIGN KEY (size_id) REFERENCES product_sizes(id)
            )
        ");
        
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS orders (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                total_amount REAL NOT NULL,
                status TEXT DEFAULT 'created',
                shipping_address TEXT,
                payment_method TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id)
            )
        ");
        
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS order_items (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                order_id INTEGER NOT NULL,
                product_id INTEGER NOT NULL,
                size_id INTEGER NOT NULL,
                quantity INTEGER NOT NULL,
                price REAL NOT NULL,
                FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
                FOREIGN KEY (product_id) REFERENCES products(id),
                FOREIGN KEY (size_id) REFERENCES product_sizes(id)
            )
        ");
        
        // Создаем тестового админа если его нет
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
        $stmt->execute(['admin@example.com']);
        if ($stmt->fetchColumn() == 0) {
            $this->createAdmin();
        }
           $this->seedSimpleProducts();
}

private function seedSimpleProducts() {
    // Проверяем, есть ли товары
    $stmt = $this->db->query("SELECT COUNT(*) FROM products");
    if ($stmt->fetchColumn() > 0) return;
    
    // 5 ПРОСТЫХ ТОВАРОВ
    $products = [
        ['Nike Air Max 90', 'мужская', 'Nike', 12999, 'Черный', 'Кроссовки с воздушной подушкой'],
        ['Adidas Stan Smith', 'унисекс', 'Adidas', 8999, 'Белый', 'Классические кроссовки'],
        ['Puma RS-X', 'женская', 'Puma', 10999, 'Розовый', 'Стильные кроссовки'],
        ['Timberland 6-Inch', 'мужская', 'Timberland', 18999, 'Желтый', 'Классические ботинки'],
        ['Converse Chuck 70', 'унисекс', 'Converse', 6999, 'Белый', 'Высокие кроссовки']
    ];
    
    foreach ($products as $i => $product) {
        $stmt = $this->db->prepare("
            INSERT INTO products (name, description, category, brand, price, color, material, status) 
            VALUES (?, ?, ?, ?, ?, ?, 'Кожа', 'active')
        ");
        $stmt->execute([$product[0], $product[5], $product[1], $product[2], $product[3], $product[4]]);
        $productId = $this->db->lastInsertId();
        
        // Главное изображение
        $stmt = $this->db->prepare("INSERT INTO product_images (product_id, image_url, is_main) VALUES (?, ?, 1)");
        $stmt->execute([$productId, "assets/images/product-$i.jpg"]);
        
        // Размеры
        $sizes = $i < 3 ? [[40,5],[41,3],[42,8],[43,2]] : [[36,4],[37,6],[38,5]];
        foreach ($sizes as $sizeData) {
            $stmt = $this->db->prepare("INSERT INTO product_sizes (product_id, size, quantity) VALUES (?, ?, ?)");
            $stmt->execute([$productId, $sizeData[0], $sizeData[1]]);
        }
    }
}

    private function createAdmin() {
        $password = password_hash('admin123', PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("INSERT INTO users (email, password, name, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['admin@example.com', $password, 'Администратор', 'admin']);
    }
    
    public function getConnection() {
        return $this->db;
    }
}
?>
