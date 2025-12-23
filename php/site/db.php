<?php
// db.php - Подключение к SQLite
$db = new PDO('sqlite:shoe_store.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>