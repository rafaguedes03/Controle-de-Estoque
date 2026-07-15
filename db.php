<?php
$dbFile = __DIR__ . '/database.sqlite';
$exists = file_exists($dbFile);
$pdo = new PDO('sqlite:' . $dbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (!$exists) {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS products (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            produto TEXT, quantidade REAL, preco REAL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");
}