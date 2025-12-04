<?php

// Pastikan file koneksi dan fungsi dasar sudah di-include
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../functions.php';

class User {
    private $pdo;

    public function __construct() {
        // Mendapatkan koneksi PDO saat objek User dibuat
        $this->pdo = connectDatabase();
    }

    /**
     * Menyimpan data pengguna baru (Registrasi)
     * @param string $username
     * @param string $email
     * @param string $password
     * @param string $role 'admin' atau 'pembeli'
     * @return bool True jika berhasil, False jika gagal
     */
    public function registerUser(string $username, string $email, string $password, string $role = 'pembeli'): bool {
        // Gunakan fungsi hashPassword dari functions.php
        $passwordHash = hashPassword($password);

        $sql = "INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)";
        
        try {
            $stmt = $this->pdo->prepare($sql);
            // Eksekusi statement dengan data yang sudah bersih
            $result = $stmt->execute([
                sanitizeInput($username),
                sanitizeInput($email),
                $passwordHash, // Hash tidak perlu disanitasi
                $role
            ]);
            return $result;
        } catch (\PDOException $e) {
            // Dalam kasus nyata, log error ini, jangan tampilkan ke user
            // echo "Error Registrasi: " . $e->getMessage();
            return false;
        }
    }

    /**
     * Mencari pengguna berdasarkan username
     * @param string $username
     * @return array|false Data pengguna jika ditemukan, False jika tidak
     */
    public function getUserByUsername(string $username) {
        $sql = "SELECT user_id, username, password_hash, role FROM users WHERE username = ?";
        
        $stmt = $this->pdo->prepare($sql);
        // Sanitasi input sebelum digunakan dalam query
        $stmt->execute([sanitizeInput($username)]);
        
        // Mengambil baris pertama sebagai array asosiatif
        return $stmt->fetch(); 
    }

    /**
     * Memeriksa kredensial login
     * @param string $username
     * @param string $password
     * @return array|false Data pengguna yang berhasil login, False jika gagal
     */
    public function login(string $username, string $password) {
        $user = $this->getUserByUsername($username);

        if ($user) {
            // Gunakan fungsi verifyPassword dari functions.php
            if (verifyPassword($password, $user['password_hash'])) {
                // Hapus password hash sebelum mengembalikan data
                unset($user['password_hash']); 
                return $user; // Login sukses
            }
        }
        return false; // Login gagal
    }
}

// --- Contoh Penggunaan (opsional, hapus saat deployment) ---
// $userModel = new User();
// $userModel->registerUser('admin_utama', 'admin@mail.com', 'passwordadmin123', 'admin');
// $userModel->registerUser('pembeli_satu', 'pembeli@mail.com', 'passwordpembeli123', 'pembeli');