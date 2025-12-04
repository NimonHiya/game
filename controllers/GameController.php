<?php

// 1. Include file yang dibutuhkan
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../models/Game.php';
require_once __DIR__ . '/../models/User.php'; // Mungkin diperlukan untuk otorisasi created_by

// Pastikan sesi sudah dimulai
startSession();

class GameController {
    private $gameModel;

    public function __construct() {
        // Konstruktor hanya menyiapkan model. Akses dikontrol oleh router.
        $this->gameModel = new Game();
    }

    /**
     * Menampilkan daftar game untuk Admin (Manage Games)
     */
    public function manageGames() {
        // Ambil semua game dari model, bisa ditambahkan fitur search di sini nanti
        $searchTerm = $_GET['search'] ?? '';
        $games = $this->gameModel->getAllGames($searchTerm);

        // Memuat tampilan manajemen game
        require_once __DIR__ . '/../views/admin/manage_games.php';
    }

    /**
     * Menangani proses Tambah/Upload Data Game (Create)
     */
    public function createGame() {
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = floatval($_POST['price'] ?? 0);
            $itchioLink = $_POST['itchio_link'] ?? '';
            
            // Logika Sederhana untuk Upload File/Link Ikon
            $iconLink = ''; 
            if (isset($_POST['icon_link']) && !empty($_POST['icon_link'])) {
                // Jika user memberikan link (opsi yang Anda berikan)
                $iconLink = $_POST['icon_link'];
            }
            // CATATAN: Implementasi upload file/ikon fisik memerlukan penanganan $_FILES 
            // dan penyimpanan ke folder /assets/images, yang kompleks. Kita gunakan link URL untuk kesederhanaan.

            if (empty($title) || empty($iconLink) || $price <= 0) {
                $error = "Judul, Link Ikon, dan Harga harus diisi dengan benar.";
            } else {
                $createdBy = $_SESSION['user_id'];
                
                $result = $this->gameModel->createGame($title, $description, $iconLink, $itchioLink, $price, $createdBy);
                
                if ($result) {
                    $success = "Data Game **" . htmlspecialchars($title) . "** berhasil ditambahkan!";
                    // Kosongkan input setelah sukses
                    $_POST = []; 
                } else {
                    $error = "Gagal menambahkan game. Coba lagi.";
                }
            }
        }
        
        // Memuat tampilan form tambah/edit (kita akan menggunakan satu view untuk keduanya)
        $game = null; // Menandakan ini adalah mode 'Tambah'
        require_once __DIR__ . '/../views/admin/game_form.php';
    }

    /**
     * Menangani proses Ubah Data Game (Update)
     */
    public function updateGame() {
        $gameId = intval($_GET['id'] ?? 0);
        
        // 1. Ambil data game yang akan diubah
        $game = $this->gameModel->getGameById($gameId);
        
        if (!$game) {
            $_SESSION['error_message'] = "Game tidak ditemukan.";
            redirect('index.php?page=manage_games');
        }

        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = floatval($_POST['price'] ?? 0);
            $itchioLink = $_POST['itchio_link'] ?? '';
            $iconLink = $_POST['icon_link'] ?? ''; // Ambil link ikon yang mungkin diperbarui

            if (empty($title) || empty($iconLink) || $price <= 0) {
                $error = "Judul, Link Ikon, dan Harga harus diisi dengan benar.";
            } else {
                $result = $this->gameModel->updateGame($gameId, $title, $description, $iconLink, $itchioLink, $price);
                
                if ($result) {
                    $success = "Data Game **" . htmlspecialchars($title) . "** berhasil diubah!";
                    // Refresh data game agar form menampilkan data terbaru
                    $game = $this->gameModel->getGameById($gameId); 
                } else {
                    $error = "Gagal mengubah game. Coba lagi.";
                }
            }
        }
        
        // Memuat tampilan form tambah/edit
        require_once __DIR__ . '/../views/admin/game_form.php';
    }

    /**
     * Menangani proses Hapus Data Game (Delete)
     */
    public function deleteGame() {
        $gameId = intval($_GET['id'] ?? 0);
        
        if ($gameId > 0) {
            $result = $this->gameModel->deleteGame($gameId);
            
            if ($result) {
                $_SESSION['success_message'] = "Game berhasil dihapus.";
            } else {
                $_SESSION['error_message'] = "Gagal menghapus game. Pastikan tidak ada transaksi yang terkait.";
            }
        }
        
        // Arahkan kembali ke halaman manajemen game
        redirect('index.php?page=manage_games');
    }
}