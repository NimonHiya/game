<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/Game.php'; // Diperlukan untuk mengambil harga game

class Cart {
    private $pdo;
    private $gameModel;

    public function __construct() {
        $this->pdo = connectDatabase();
        $this->gameModel = new Game();
    }

    // ===================================
    // CREATE/UPDATE (Tambah ke Cart)
    // ===================================
    
    /**
     * Menambahkan game ke keranjang belanja pengguna.
     * Jika keranjang belum ada, akan dibuat.
     * Jika item sudah ada, kuantitasnya akan diabaikan (karena 1 game = 1 lisensi)
     * atau kita bisa menganggap kuantitas selalu 1 untuk setiap item unik game.
     * * NOTE: Dalam kasus game digital, biasanya kuantitas selalu 1. 
     * Kita akan menggunakan logika "upsert" (INSERT OR UPDATE) hanya untuk memastikan item tersebut ada.
     * @param int $userId ID pengguna (Pembeli)
     * @param int $gameId ID Game
     * @return bool True jika berhasil, False jika gagal
     */
    public function addToCart(int $userId, int $gameId): bool {
        try {
            // 1. Dapatkan atau buat Cart ID untuk user
            $cartId = $this->getOrCreateCartId($userId);
            if (!$cartId) {
                return false;
            }

            // 2. Ambil detail game untuk mendapatkan harga saat ini
            $game = $this->gameModel->getGameById($gameId);
            if (!$game) {
                return false; // Game tidak ditemukan
            }
            $price = $game['price'];

            // 3. Cek apakah item sudah ada di cart_items
            $checkSql = "SELECT item_id FROM cart_items WHERE cart_id = ? AND game_id = ?";
            $checkStmt = $this->pdo->prepare($checkSql);
            $checkStmt->execute([$cartId, $gameId]);
            $existingItem = $checkStmt->fetch();

            if ($existingItem) {
                // Item sudah ada, kuantitas tidak perlu diubah (karena kuantitas = 1)
                // Hanya update price_at_addition jika perlu (opsional)
                // return true; 
                // Kita anggap berhasil jika item sudah ada
                return true;
            } else {
                // Item belum ada, tambahkan
                $insertSql = "INSERT INTO cart_items (cart_id, game_id, quantity, price_at_addition) 
                              VALUES (?, ?, 1, ?)";
                $insertStmt = $this->pdo->prepare($insertSql);
                return $insertStmt->execute([$cartId, $gameId, $price]);
            }
            
        } catch (\PDOException $e) {
            // echo "Error Add To Cart: " . $e->getMessage();
            return false;
        }
    }

    /**
     * Helper: Mendapatkan Cart ID, atau membuatnya jika belum ada.
     */
    private function getOrCreateCartId(int $userId): ?int {
        // Cek apakah user sudah punya cart yang aktif
        $sql = "SELECT cart_id FROM carts WHERE user_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId]);
        $cart = $stmt->fetch();

        if ($cart) {
            return $cart['cart_id'];
        }

        // Jika belum ada, buat cart baru
        $insertSql = "INSERT INTO carts (user_id) VALUES (?)";
        $insertStmt = $this->pdo->prepare($insertSql);
        
        if ($insertStmt->execute([$userId])) {
            // Ambil ID yang baru dibuat
            return $this->pdo->lastInsertId();
        }

        return null;
    }

    // ===================================
    // READ (Lihat Cart)
    // ===================================

    /**
     * Mengambil semua item dalam keranjang pengguna.
     * @param int $userId ID pengguna
     * @return array Daftar item cart
     */
    public function getCartItems(int $userId): array {
        $sql = "SELECT 
                    ci.item_id, 
                    ci.game_id, 
                    ci.quantity,
                    ci.price_at_addition,
                    g.title AS game_title,
                    g.icon_link
                FROM cart_items ci
                JOIN carts c ON ci.cart_id = c.cart_id
                JOIN games g ON ci.game_id = g.game_id
                WHERE c.user_id = ?";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    
    // ===================================
    // DELETE (Hapus dari Cart)
    // ===================================

    /**
     * Menghapus item tertentu dari keranjang.
     * @param int $itemId ID item di cart_items
     * @param int $userId ID pengguna (untuk keamanan, memastikan user hanya menghapus itemnya sendiri)
     * @return bool True jika berhasil dihapus
     */
    public function removeFromCart(int $itemId, int $userId): bool {
        // Gabungkan JOIN untuk memastikan item yang dihapus milik user ini
        $sql = "DELETE ci FROM cart_items ci
                JOIN carts c ON ci.cart_id = c.cart_id
                WHERE ci.item_id = ? AND c.user_id = ?";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$itemId, $userId]);
    }
    
    /**
     * Mengosongkan seluruh keranjang pengguna (digunakan setelah checkout berhasil).
     * @param int $userId ID pengguna
     * @return bool True jika berhasil
     */
    public function clearCart(int $userId): bool {
        try {
            // 1. Dapatkan Cart ID
            $sql = "SELECT cart_id FROM carts WHERE user_id = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$userId]);
            $cart = $stmt->fetch();

            if ($cart) {
                $cartId = $cart['cart_id'];
                
                // 2. Hapus semua item dari cart_items
                $deleteSql = "DELETE FROM cart_items WHERE cart_id = ?";
                $deleteStmt = $this->pdo->prepare($deleteSql);
                $deleteStmt->execute([$cartId]);
                
                return true;
            }
            return true; // Tidak ada cart, jadi anggap sudah bersih
        } catch (\PDOException $e) {
            // echo "Error Clear Cart: " . $e->getMessage();
            return false;
        }
    }
}