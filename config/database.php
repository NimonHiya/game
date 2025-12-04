<?php

// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root'); 
define('DB_PASS', '');     
define('DB_NAME', 'game_store_db');

/**
 * Fungsi untuk membuat dan mengembalikan koneksi database (PDO)
 * * @return PDO Objek koneksi PDO
 */
function connectDatabase() {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, 
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (\PDOException $e) {
        // Hentikan script dan tampilkan error jika koneksi gagal
        die("Koneksi Database Gagal: " . $e->getMessage());
    }
}

