<?php

// 1. Include file yang dibutuhkan
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../models/Transaction.php';
require_once __DIR__ . '/../models/Cart.php'; // Diperlukan untuk cek cart

// Pastikan sesi sudah dimulai
startSession();

class TransactionController {
    private $transactionModel;
    private $cartModel;
    private $userId;

    public function __construct() {
        // Ambil User ID dari session jika ada
        if (isLoggedIn()) {
            $this->userId = $_SESSION['user_id'];
        }
        $this->transactionModel = new Transaction();
        $this->cartModel = new Cart();
    }

    // ===================================
    // PEMBELI FLOW: Checkout & Upload Bukti
    // ===================================

    /**
     * Menangani proses checkout (pemindahan item dari cart ke transaksi).
     */
    public function checkout() {
        if (!isLoggedIn()) {
            redirect('index.php?page=login');
        }

        $cartItems = $this->cartModel->getCartItems($this->userId);
        $totalAmount = 0;
        foreach ($cartItems as $item) {
            $totalAmount += $item['price_at_addition'] * $item['quantity'];
        }

        if (empty($cartItems)) {
            $_SESSION['error_message'] = "Keranjang belanja Anda kosong.";
            redirect('index.php?page=cart');
            return;
        }

        // Memproses Transaksi hanya jika POST dilakukan (dari tombol "Bayar Sekarang")
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $transactionId = $this->transactionModel->createTransaction($this->userId, $totalAmount);

            if ($transactionId) {
                $_SESSION['success_message'] = "Transaksi berhasil dibuat. Silakan lakukan pembayaran.";
                // Arahkan ke halaman upload bukti pembayaran
                redirect("index.php?page=payment_proof&transaction_id=" . $transactionId);
                return;
            } else {
                $_SESSION['error_message'] = "Gagal memproses transaksi. Silakan coba lagi.";
                redirect('index.php?page=cart');
                return;
            }
        }

        // Tampilkan ringkasan checkout (views/pembeli/checkout.php)
        require_once __DIR__ . '/../views/pembeli/checkout.php';
    }
    
    /**
     * Menampilkan form dan memproses upload bukti pembayaran.
     */
    public function uploadProof() {
        if (!isLoggedIn()) {
            redirect('index.php?page=login');
        }

        $transactionId = intval($_GET['transaction_id'] ?? 0);
        // (CATATAN: Di dunia nyata, Anda perlu validasi apakah transaksi ini benar milik user ini)
        
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $proofLink = $_POST['proof_link'] ?? '';
            
            if (empty($proofLink)) {
                $error = "Link Bukti Pembayaran harus diisi.";
            } else {
                $result = $this->transactionModel->updatePaymentProof($transactionId, $proofLink);
                
                if ($result) {
                    $_SESSION['success_message'] = "Bukti pembayaran berhasil diupload! Admin akan segera memproses Konfirmasi Pembelian Anda.";
                    redirect('index.php?page=home'); // Arahkan ke halaman utama
                    return;
                } else {
                    $error = "Gagal mengupload bukti. Pastikan ID transaksi benar dan status masih 'pending'.";
                }
            }
        }
        
        // Tampilkan views/pembeli/payment_proof.php
        require_once __DIR__ . '/../views/pembeli/payment_proof.php';
    }

    // ===================================
    // ADMIN FLOW: Konfirmasi Pembelian
    // ===================================

    /**
     * Menampilkan daftar transaksi yang perlu dikonfirmasi (status 'paid').
     * Implementasi fitur Konfirmasi Pembelian.
     */
    public function showPendingConfirmations() {
        if (!hasRole('admin')) {
            redirect('index.php?page=login');
        }

        // Ambil transaksi yang statusnya 'paid'
        $transactions = $this->transactionModel->getTransactionsByStatus('paid');

        // Tampilkan views/admin/confirm_purchase.php
        require_once __DIR__ . '/../views/admin/confirm_purchase.php';
    }
    
    /**
     * Aksi Admin untuk mengkonfirmasi transaksi.
     */
    public function confirmTransaction() {
        if (!hasRole('admin')) {
            redirect('index.php?page=login');
        }

        $transactionId = intval($_GET['id'] ?? 0);
        $adminId = $_SESSION['user_id'];

        if ($transactionId > 0) {
            $result = $this->transactionModel->confirmTransaction($transactionId, $adminId);
            
            if ($result) {
                $_SESSION['success_message'] = "Transaksi ID {$transactionId} berhasil dikonfirmasi dan game telah diberikan kepada Pembeli.";
            } else {
                $_SESSION['error_message'] = "Gagal mengkonfirmasi transaksi ID {$transactionId}. Pastikan statusnya masih 'paid'.";
            }
        } else {
            $_SESSION['error_message'] = "ID Transaksi tidak valid.";
        }

        // Arahkan kembali ke halaman konfirmasi
        redirect('index.php?page=confirm_purchase');
    }
}