<?php

// ===================================
// FUNGSI KEAMANAN (SECURITY)
// ===================================

/**
 * Meng-hash password menggunakan algoritma BCRYPT (paling direkomendasikan).
 * Digunakan saat Registrasi atau mengubah Password.
 * @param string $password Password plain text dari user
 * @return string Password yang sudah di-hash
 */
function hashPassword(string $password): string {
    return password_hash($password, PASSWORD_BCRYPT);
}

/**
 * Memverifikasi password yang dimasukkan user dengan hash di database.
 * Digunakan saat Login.
 * @param string $password Password plain text dari user
 * @param string $hash Hash password dari database
 * @return bool True jika cocok, False jika tidak
 */
function verifyPassword(string $password, string $hash): bool {
    return password_verify($password, $hash);
}

/**
 * Membersihkan input string dari user untuk mencegah XSS (Cross-Site Scripting).
 * @param string $data Input yang perlu dibersihkan
 * @return string Input yang sudah bersih
 */
function sanitizeInput(string $data): string {
    // Menghapus spasi di awal dan akhir
    $data = trim($data);
    // Menghapus backslashes (meskipun PHP modern biasanya sudah menangani ini)
    $data = stripslashes($data);
    // Mengubah karakter khusus menjadi entitas HTML (misalnya < menjadi &lt;)
    $data = htmlspecialchars($data);
    return $data;
}

// ===================================
// FUNGSI SESI (SESSION) & AUTENTIKASI
// ===================================

/**
 * Memastikan sesi dimulai. Panggil di awal setiap file yang menggunakan $_SESSION.
 */
function startSession() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
}

/**
 * Fungsi untuk memeriksa apakah user sudah login.
 * @return bool True jika user sudah login (session user_id ada), False jika tidak
 */
function isLoggedIn(): bool {
    startSession();
    return isset($_SESSION['user_id']);
}

/**
 * Fungsi untuk memeriksa role user (Admin atau Pembeli).
 * @param string $requiredRole 'admin' atau 'pembeli'
 * @return bool True jika user login dan memiliki role yang dibutuhkan
 */
function hasRole(string $requiredRole): bool {
    startSession();
    return isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === $requiredRole;
}

/**
 * Mengarahkan user ke halaman lain.
 * @param string $url URL tujuan
 */
function redirect(string $url) {
    header("Location: " . $url);
    exit();
}

// ===================================
// FUNGSI LAIN-LAIN
// ===================================

/**
 * Memformat angka menjadi format mata uang Rupiah (IDR).
 * @param float $number Angka yang akan diformat
 * @return string String format mata uang
 */
function formatRupiah(float $number): string {
    return 'Rp ' . number_format($number, 0, ',', '.');
}

/**
 * Pastikan user sudah login, jika belum redirect ke halaman login.
 */
function ensureLoggedIn() {
    startSession();
    if (!isLoggedIn()) {
        redirect('index.php?page=login');
    }
}

/**
 * Pastikan user adalah admin, jika tidak maka redirect ke halaman login.
 */
function ensureAdmin() {
    startSession();
    if (!hasRole('admin')) {
        redirect('index.php?page=login');
    }
}