<?php

// 1. Include semua file yang dibutuhkan
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../models/User.php';

// Pastikan sesi sudah dimulai
startSession();

class AuthController {
    private $userModel;

    public function __construct() {
        // Inisialisasi model User
        $this->userModel = new User();
    }

    /**
     * Menangani proses Login (Admin dan Pembeli)
     */
    public function login() {
        // Jika user sudah login, arahkan ke dashboard/home
        if (isLoggedIn()) {
            redirect($_SESSION['role'] === 'admin' ? 'index.php?page=admin_dashboard' : 'index.php');
            return;
        }

        $error = '';
        
        // Memeriksa apakah form sudah di-submit
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            // 1. Validasi input
            if (empty($username) || empty($password)) {
                $error = "Username dan Password harus diisi.";
            } else {
                // 2. Panggil fungsi login dari Model
                $user = $this->userModel->login($username, $password);

                if ($user) {
                    // 3. Login Sukses: Set session
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role']; // Menentukan privilege

                    // 4. Arahkan sesuai role
                    if ($user['role'] === 'admin') {
                        redirect('index.php?page=admin_dashboard');
                    } else {
                        redirect('index.php'); // Pembeli diarahkan ke home/toko
                    }
                } else {
                    $error = "Username atau Password salah.";
                }
            }
        }
        
        // Memuat tampilan Login
        require_once __DIR__ . '/../views/auth/login.php';
    }

    /**
     * Menangani proses Registrasi (Hanya untuk Pembeli)
     */
    public function register() {
        if (isLoggedIn()) {
            redirect('index.php');
            return;
        }

        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $passwordConfirm = $_POST['password_confirm'] ?? '';

            // Validasi data
            if (empty($username) || empty($email) || empty($password) || empty($passwordConfirm)) {
                $error = "Semua kolom harus diisi.";
            } elseif ($password !== $passwordConfirm) {
                $error = "Konfirmasi Password tidak cocok.";
            } else {
                // Role default adalah 'pembeli'
                $result = $this->userModel->registerUser($username, $email, $password, 'pembeli');
                
                if ($result) {
                    // Registrasi Sukses: Arahkan ke halaman login
                    $_SESSION['success_message'] = "Registrasi berhasil! Silakan Login.";
                    redirect('index.php?page=login');
                } else {
                    $error = "Registrasi gagal. Mungkin Username atau Email sudah terdaftar.";
                }
            }
        }

        // Memuat tampilan Registrasi
        require_once __DIR__ . '/../views/auth/register.php';
    }

    /**
     * Menangani proses Logout
     */
    public function logout() {
        startSession();
        // Hapus semua variabel sesi
        $_SESSION = array();
        // Hancurkan sesi
        session_destroy();
        // Arahkan kembali ke halaman utama atau login
        redirect('index.php');
    }
}