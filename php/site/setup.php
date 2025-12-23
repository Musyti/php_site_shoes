<?php
// setup.php - Создание БД и таблиц
$db = new PDO('sqlite:shoe_store.db');

// Таблицы (упрощённые из ТЗ)
$db->exec("CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL,
    name TEXT NOT NULL,
    role TEXT DEFAULT 'user'
)");

$db->exec("CREATE TABLE IF NOT EXISTS products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    price REAL NOT NULL,
    category TEXT,
    description TEXT
)");

$db->exec("CREATE TABLE IF NOT EXISTS product_sizes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    product_id INTEGER,
    size REAL,
    quantity INTEGER DEFAULT 0,
    FOREIGN KEY (product_id) REFERENCES products(id)
)");

$db->exec("CREATE TABLE IF NOT EXISTS carts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER,
    FOREIGN KEY (user_id) REFERENCES users(id)
)");

$db->exec("CREATE TABLE IF NOT EXISTS cart_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    cart_id INTEGER,
    product_id INTEGER,
    size_id INTEGER,
    quantity INTEGER,
    FOREIGN KEY (cart_id) REFERENCES carts(id),
    FOREIGN KEY (product_id) REFERENCES products(id),
    FOREIGN KEY (size_id) REFERENCES product_sizes(id)
)");

// Тестовые данные
$db->exec("INSERT OR IGNORE INTO products (name, price, category, description) VALUES 
    ('Кроссовки Nike', 5000, 'Мужская', 'Удобные кроссовки'),
    ('Ботинки Adidas', 7000, 'Женская', 'Стильные ботинки')");

$db->exec("INSERT OR IGNORE INTO product_sizes (product_id, size, quantity) VALUES 
    (1, 42, 10), (1, 43, 5), (2, 38, 8)");

echo "БД создана! Удали этот файл после запуска.";
?>