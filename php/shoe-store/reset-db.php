<?php
require_once __DIR__ . '/includes/config.php';
@unlink(__DIR__ . '/database.sqlite'); // Удаляем старую БД
$db = new Database();
echo "✅ База данных пересоздана с 5 товарами!<br>
     <a href='index.php'>→ Перейти на главную</a>";
?>
