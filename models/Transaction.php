<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/Cart.php'; // Diperlukan untuk mengambil item cart dan membersihkan cart

class Transaction {
    private $pdo;
    private $cartModel;

    public function __construct() {
        $this->pdo = connectDatabase();
        $this->cartModel = new Cart();
    }

    // ===================================
    // CREATE (Membuat Transaksi dari Cart)
    // ===================================

    /**
     * Memproses checkout: memindahkan item dari cart ke tabel transaksi.
     * @param int $userId ID pengguna (Pembeli)
     * @param float $totalAmount Total biaya transaksi
     * @return int|false ID Transaksi baru jika berhasil, False jika gagal
     */
    public function createTransaction(int $userId, float $totalAmount) {
        // Ambil semua item dari cart
        $cartItems = $this->cartModel->getCartItems($userId);

        if (empty($cartItems)) {
            return false;
        }

        try {
            // 1. Mulai Transaksi Database (PENTING untuk Atomisitas)
            $this->pdo->beginTransaction();

            // 2. Masukkan data ke tabel TRANSACTIONS
            $transSql = "INSERT INTO transactions (user_id, total_amount, status) 
                         VALUES (?, ?, 'pending')";
            $transStmt = $this->pdo->prepare($transSql);
            $transStmt->execute([$userId, $totalAmount]);
            $transactionId = $this->pdo->lastInsertId();

            // 3. Masukkan item cart ke tabel TRANSACTION_ITEMS
            $itemSql = "INSERT INTO transaction_items (transaction_id, game_id, price_at_purchase) 
                        VALUES (?, ?, ?)";
            $itemStmt = $this->pdo->prepare($itemSql);
            
            foreach ($cartItems as $item) {
                $itemStmt->execute([
                    $transactionId,
                    $item['game_id'],
                    $item['price_at_addition'] // Gunakan harga saat dimasukkan ke cart
                ]);
            }

            // 4. Bersihkan Cart Pembeli
            $this->cartModel->clearCart($userId);

            // 5. Commit Transaksi Database
            $this->pdo->commit();
            
            return $transactionId;

        } catch (\PDOException $e) {
            // Rollback jika terjadi kegagalan (misalnya, foreign key error)
            $this->pdo->rollBack();
            // echo "Error Transaksi: " . $e->getMessage();
            return false;
        }
    }
    
    // ===================================
    // READ (Untuk Admin: Konfirmasi Pembelian)
    // ===================================

    /**
     * Mengambil daftar transaksi berdasarkan status (untuk Admin).
     * @param string $status 'pending', 'paid', 'confirmed', atau null untuk semua
     * @return array Daftar transaksi
     */
    public function getTransactionsByStatus(string $status = 'pending'): array {
        $sql = "SELECT 
                    t.transaction_id, 
                    t.transaction_date, 
                    t.total_amount, 
                    t.status, 
                    t.payment_proof_link,
                    u.username AS buyer_username
                FROM transactions t
                JOIN users u ON t.user_id = u.user_id
                WHERE t.status = ?
                ORDER BY t.transaction_date DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$status]);
        return $stmt->fetchAll();
    }
    
    // ===================================
    // UPDATE (Upload Bukti dan Konfirmasi)
    // ===================================

    /**
     * Pembeli mengupload bukti pembayaran (Update status ke 'paid').
     * @param int $transactionId
     * @param string $proofLink Link ke bukti pembayaran
     * @return bool
     */
    public function updatePaymentProof(int $transactionId, string $proofLink): bool {
        $sql = "UPDATE transactions SET status = 'paid', payment_proof_link = ? 
                WHERE transaction_id = ? AND status = 'pending'";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([sanitizeInput($proofLink), $transactionId]);
    }

    /**
     * Admin mengkonfirmasi transaksi (Konfirmasi Pembelian).
     * @param int $transactionId
     * @param int $adminId ID Admin yang mengkonfirmasi
     * @return bool
     */
    public function confirmTransaction(int $transactionId, int $adminId): bool {
        $sql = "UPDATE transactions SET status = 'confirmed', admin_confirmed_by = ?, confirmed_at = CURRENT_TIMESTAMP
                WHERE transaction_id = ? AND status = 'paid'";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$adminId, $transactionId]);
    }
}