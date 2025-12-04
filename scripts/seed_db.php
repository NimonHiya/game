<?php
// Seed script: creates minimal `users` and `games` tables if missing and inserts sample rows.
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../functions.php';

try {
    $pdo = connectDatabase();

    // Create users table if not exists
    $sqlUsers = "CREATE TABLE IF NOT EXISTS users (
        user_id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100) NOT NULL UNIQUE,
        email VARCHAR(255) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        role VARCHAR(50) NOT NULL DEFAULT 'pembeli',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

    // Create games table if not exists
    $sqlGames = "CREATE TABLE IF NOT EXISTS games (
        game_id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        icon_link VARCHAR(255),
        itchio_link VARCHAR(255),
        price DECIMAL(12,2) NOT NULL DEFAULT 0,
        created_by INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

    $pdo->exec($sqlUsers);
    $pdo->exec($sqlGames);

    echo "Ensured tables: users, games.\n";

    // Insert admin user if not exists
    $adminUsername = 'admin';
    $adminEmail = 'admin@example.com';
    $adminPassword = 'admin123';

    $stmt = $pdo->prepare('SELECT user_id FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$adminUsername]);
    $admin = $stmt->fetch();

    if (!$admin) {
        $hash = hashPassword($adminPassword);
        $insert = $pdo->prepare('INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)');
        $insert->execute([$adminUsername, $adminEmail, $hash, 'admin']);
        echo "Inserted admin user: {$adminUsername} / {$adminPassword}\n";
    } else {
        echo "Admin user already exists.\n";
    }

    // Insert buyer user if not exists
    $buyerUsername = 'buyer';
    $buyerEmail = 'buyer@example.com';
    $buyerPassword = 'buyer123';

    $stmt = $pdo->prepare('SELECT user_id FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$buyerUsername]);
    $buyer = $stmt->fetch();

    if (!$buyer) {
        $hash = hashPassword($buyerPassword);
        $insert = $pdo->prepare('INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)');
        $insert->execute([$buyerUsername, $buyerEmail, $hash, 'pembeli']);
        echo "Inserted buyer user: {$buyerUsername} / {$buyerPassword}\n";
    } else {
        echo "Buyer user already exists.\n";
    }

    // Get admin id for created_by
    $stmt = $pdo->prepare('SELECT user_id FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$adminUsername]);
    $admin = $stmt->fetch();
    $adminId = $admin ? (int)$admin['user_id'] : null;

    // Sample games to insert
    $games = [
        ['title' => 'Adventure Time', 'desc' => 'A cozy platformer with charming pixel art.', 'icon' => 'game1.png', 'itchio' => '', 'price' => 55000.00],
        ['title' => 'Space Runner', 'desc' => 'Fast-paced endless runner in space.', 'icon' => 'game2.png', 'itchio' => '', 'price' => 99000.00],
        ['title' => 'Medieval Wars', 'desc' => 'Strategy game with castle sieges.', 'icon' => 'game3.png', 'itchio' => '', 'price' => 150000.00],
        ['title' => 'Cyberpunk Racer', 'desc' => 'High-speed racing in neon city.', 'icon' => 'game4.png', 'itchio' => '', 'price' => 75000.00],
    ];

    $insertGame = $pdo->prepare('SELECT game_id FROM games WHERE title = ? LIMIT 1');
    $doInsert = $pdo->prepare('INSERT INTO games (title, description, icon_link, itchio_link, price, created_by) VALUES (?, ?, ?, ?, ?, ?)');

    foreach ($games as $g) {
        $insertGame->execute([$g['title']]);
        $existing = $insertGame->fetch();
        if ($existing) {
            echo "Game exists: {$g['title']}\n";
            continue;
        }
        $doInsert->execute([$g['title'], $g['desc'], $g['icon'], $g['itchio'], $g['price'], $adminId]);
        echo "Inserted game: {$g['title']}\n";
    }

    echo "Seeding completed.\n";

} catch (Exception $e) {
    echo "Error in seeding DB: " . $e->getMessage() . "\n";
    exit(1);
}
