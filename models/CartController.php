<?php

// 1. Include file yang dibutuhkan
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../models/Cart.php';

// Pastikan sesi sudah dimulai
startSession();

class CartController {
    private $cartModel;
    private $userId;

    public function __construct() {
        // Konstruktor hanya menyiapkan model dan userId (jangan redirect di sini)
        $this->cartModel = new Cart();
        $this->userId = $_SESSION['user_id'] ?? null;
    }

    /**
     * Menambahkan Game ke Cart
     */
    public function addToCart() {
        $gameId = intval($_GET['game_id'] ?? 0);
        
        if ($gameId > 0) {
            $result = $this->cartModel->addToCart($this->userId, $gameId);
            
            if ($result) {
                $_SESSION['success_message'] = "Game berhasil ditambahkan ke keranjang!";
            } else {
                $_SESSION['error_message'] = "Gagal menambahkan game. Mungkin game tidak tersedia.";
            }
        } else {
            $_SESSION['error_message'] = "ID Game tidak valid.";
        }
        
        // Arahkan user kembali ke halaman toko (home)
        redirect('index.php');
    }

    /**
     * Menampilkan isi Cart
     */
    public function showCart() {
        $cartItems = $this->cartModel->getCartItems($this->userId);
        $totalAmount = 0;
        
        // Hitung total belanja
        foreach ($cartItems as $item) {
            $totalAmount += $item['price_at_addition'] * $item['quantity'];
        }
        
        // Memuat views/pembeli/cart.php
        require_once __DIR__ . '/../views/pembeli/cart.php';
    }

    /**
     * Menghapus item dari Cart
     */
    public function removeFromCart() {
        $itemId = intval($_GET['item_id'] ?? 0);
        
        if ($itemId > 0) {
            $result = $this->cartModel->removeFromCart($itemId, $this->userId);
            
            if ($result) {
                $_SESSION['success_message'] = "Item berhasil dihapus dari keranjang.";
            } else {
                $_SESSION['error_message'] = "Gagal menghapus item.";
            }
        }
        
        // Arahkan kembali ke halaman cart
        redirect('index.php?page=cart');
    }
}