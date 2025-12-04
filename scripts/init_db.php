<?php
// Simple DB init script to create carts and cart_items tables if they don't exist.
require_once __DIR__ . '/../config/database.php';

try {
    $pdo = connectDatabase();

    // Create carts table
    $sql1 = "CREATE TABLE IF NOT EXISTS carts (
        cart_id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

    // Create cart_items table
    $sql2 = "CREATE TABLE IF NOT EXISTS cart_items (
        item_id INT AUTO_INCREMENT PRIMARY KEY,
        cart_id INT NOT NULL,
        game_id INT NOT NULL,
        quantity INT NOT NULL DEFAULT 1,
        price_at_addition DECIMAL(12,2) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_cart_id (cart_id),
        INDEX idx_game_id (game_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

    $pdo->exec($sql1);
    $pdo->exec($sql2);

    echo "Database initialization completed. Tables 'carts' and 'cart_items' are present.\n";
} catch (Exception $e) {
    echo "Error initializing database: " . $e->getMessage() . "\n";
    exit(1);
}
