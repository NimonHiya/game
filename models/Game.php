<?php

// Pastikan file koneksi dan fungsi dasar sudah di-include
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../functions.php';

class Game {
    private $pdo;

    public function __construct() {
        // Mendapatkan koneksi PDO saat objek Game dibuat
        $this->pdo = connectDatabase();
    }

    // ===================================
    // CREATE (Tambah/Upload Data Game)
    // ===================================
    
    /**
     * Menyimpan data game baru ke database.
     * @param string $title
     * @param string $description
     * @param string $iconLink Link ke ikon/gambar game
     * @param string $itchioLink Link ke itch.io (opsional)
     * @param float $price Harga game
     * @param int $createdBy ID User (Admin) yang menambahkan
     * @return bool True jika berhasil, False jika gagal
     */
    public function createGame(string $title, string $description, string $iconLink, 
                               string $itchioLink, float $price, int $createdBy): bool {
        
        $sql = "INSERT INTO games (title, description, icon_link, itchio_link, price, created_by) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        try {
            $stmt = $this->pdo->prepare($sql);
            $result = $stmt->execute([
                sanitizeInput($title),
                sanitizeInput($description),
                sanitizeInput($iconLink),
                sanitizeInput($itchioLink),
                $price, // Harga adalah float, tidak perlu disanitasi string
                $createdBy
            ]);
            return $result;
        } catch (\PDOException $e) {
            // Dalam kasus nyata, log error ini
            // echo "Error Create Game: " . $e->getMessage();
            return false;
        }
    }

    // ===================================
    // READ (Pencarian/Search Data Game)
    // ===================================

    /**
     * Mengambil daftar game, bisa dengan filter pencarian.
     * @param string $searchTerm Kata kunci pencarian (berdasarkan title/description)
     * @return array Daftar game
     */
    public function getAllGames(string $searchTerm = ''): array {
        $sql = "SELECT game_id, title, description, icon_link, price FROM games";
        $params = [];
        
        // Menambahkan filter pencarian jika ada
        if (!empty($searchTerm)) {
            // Mencari kata kunci di kolom title ATAU description
            $sql .= " WHERE title LIKE ? OR description LIKE ?";
            // Tambahkan wildcard % untuk pencarian parsial
            $likeTerm = '%' . sanitizeInput($searchTerm) . '%';
            $params = [$likeTerm, $likeTerm];
        }

        $sql .= " ORDER BY created_at DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Mengambil detail satu game berdasarkan ID.
     * @param int $gameId
     * @return array|false Detail game jika ditemukan
     */
    public function getGameById(int $gameId) {
        $sql = "SELECT * FROM games WHERE game_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$gameId]);
        
        return $stmt->fetch();
    }

    // ===================================
    // UPDATE (Ubah Data Game)
    // ===================================

    /**
     * Memperbarui data game yang sudah ada.
     * @param int $gameId
     * @param string $title
     * @param string $description
     * @param string $iconLink
     * @param string $itchioLink
     * @param float $price
     * @return bool True jika berhasil, False jika gagal
     */
    public function updateGame(int $gameId, string $title, string $description, string $iconLink, 
                               string $itchioLink, float $price): bool {
        
        $sql = "UPDATE games SET title = ?, description = ?, icon_link = ?, 
                itchio_link = ?, price = ? WHERE game_id = ?";
        
        try {
            $stmt = $this->pdo->prepare($sql);
            $result = $stmt->execute([
                sanitizeInput($title),
                sanitizeInput($description),
                sanitizeInput($iconLink),
                sanitizeInput($itchioLink),
                $price,
                $gameId
            ]);
            // execute() mengembalikan true jika query berhasil, bahkan jika 0 baris diubah
            // Untuk memastikan baris benar-benar diubah, Anda bisa cek $stmt->rowCount()
            return $result; 
        } catch (\PDOException $e) {
            // echo "Error Update Game: " . $e->getMessage();
            return false;
        }
    }

    // ===================================
    // DELETE (Hapus Data Game)
    // ===================================

    /**
     * Menghapus data game dari database.
     * @param int $gameId
     * @return bool True jika berhasil, False jika gagal
     */
    public function deleteGame(int $gameId): bool {
        // HATI-HATI: Anda harus memastikan bahwa game tidak terikat dengan transaction_items 
        // atau carts sebelum menghapusnya. Jika terikat (Foreign Key RESTRICT), 
        // Anda harus menghapus relasinya dulu atau mengubah foreign key menjadi CASCADE/SET NULL.
        $sql = "DELETE FROM games WHERE game_id = ?";
        
        try {
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$gameId]);
        } catch (\PDOException $e) {
            // echo "Error Delete Game: " . $e->getMessage();
            return false;
        }
    }
}