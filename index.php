<?php

// 1. Sertakan file fungsi dasar dan Controller
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/GameController.php'; 
require_once __DIR__ . '/models/CartController.php'; 
// TAMBAH: Sertakan TransactionController
require_once __DIR__ . '/controllers/TransactionController.php'; 

// Pastikan sesi dimulai untuk seluruh aplikasi
startSession();

// Ambil parameter 'page' dari URL. Defaultnya adalah 'home'.
$page = $_GET['page'] ?? 'home';

// ===============================================
// ROUTER LOGIKA UTAMA
// ===============================================

// Inisialisasi Controller akan dilakukan per-route untuk mencegah
// konstruktor yang memaksa redirect dieksekusi sebelum router berjalan.

switch ($page) {
    // --- AUTENTIKASI ---
    case 'login':
        $auth = new AuthController();
        $auth->login();
        break;
    case 'register':
        $auth = new AuthController();
        $auth->register();
        break;
    case 'logout':
        $auth = new AuthController();
        $auth->logout();
        break;

    // --- MANAJEMEN GAME (ADMIN) ---
    case 'admin_dashboard':
        ensureAdmin();
        require_once __DIR__ . '/views/admin/dashboard.php';
        break;
    case 'manage_games':
        ensureAdmin();
        $game = new GameController();
        $game->manageGames(); break;
    case 'create_game':
        ensureAdmin();
        $game = new GameController();
        $game->createGame(); break;
    case 'edit_game':
        ensureAdmin();
        $game = new GameController();
        $game->updateGame(); break;
    case 'delete_game':
        ensureAdmin();
        $game = new GameController();
        $game->deleteGame(); break;
        
    // --- CART (PEMBELI) ---
    case 'add_to_cart':
        ensureLoggedIn();
        $cart = new CartController();
        $cart->addToCart(); break;
    case 'cart':
        ensureLoggedIn();
        $cart = new CartController();
        $cart->showCart(); break;
    case 'remove_from_cart':
        ensureLoggedIn();
        $cart = new CartController();
        $cart->removeFromCart(); break;
        
    // --- TRANSAKSI (PEMBELI & ADMIN) ---

    // 1. Checkout (Ringkasan dan Pembuatan Transaksi ID)
    case 'checkout':
        ensureLoggedIn();
        $transaction = new TransactionController();
        $transaction->checkout(); break;

    // 2. Upload Bukti Pembayaran (Oleh Pembeli)
    case 'payment_proof':
        ensureLoggedIn();
        $transaction = new TransactionController();
        $transaction->uploadProof(); break;

    // 3. Konfirmasi Pembelian (Oleh Admin - Lihat Daftar Pending)
    case 'confirm_purchase':
        ensureAdmin();
        $transaction = new TransactionController();
        $transaction->showPendingConfirmations(); break;
        
    // 4. Aksi Konfirmasi Transaksi (Oleh Admin)
    case 'confirm_transaction':
        ensureAdmin();
        $transaction = new TransactionController();
        $transaction->confirmTransaction(); break;

    // --- HOME (DEFAULT) ---
    case 'home':
    default:
        require_once __DIR__ . '/views/home.php';
        break;
}