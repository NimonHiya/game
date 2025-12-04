<?php 
if (!isset($games)) {
    $games = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Game - Admin</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f8f9fa; margin: 0; padding: 0; }
        .header { background-color: #007bff; color: white; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; }
        .header a { color: #ffc107; text-decoration: none; margin-left: 20px; }
        .container { width: 95%; margin: 20px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        h2 { border-bottom: 2px solid #007bff; padding-bottom: 10px; margin-bottom: 20px; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .alert-error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .btn-add { padding: 10px 15px; background-color: #28a745; color: white; text-decoration: none; border-radius: 4px; margin-bottom: 20px; display: inline-block; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table th, table td { border: 1px solid #dee2e6; padding: 12px; text-align: left; }
        table th { background-color: #e9ecef; }
        .action-links a { margin-right: 10px; text-decoration: none; padding: 5px 10px; border-radius: 4px; }
        .edit-link { background-color: #ffc107; color: #333; }
        .delete-link { background-color: #dc3545; color: white; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Kelola Data Game</h1>
        <nav>
            <a href="index.php?page=admin_dashboard">Dashboard</a>
            <a href="index.php">Lihat Toko</a>
            <a href="index.php?page=logout">Logout</a>
        </nav>
    </div>

    <div class="container">
        <h2>Daftar Game</h2>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert-success">
                <?php echo htmlspecialchars($_SESSION['success_message']); ?>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert-error">
                <?php echo htmlspecialchars($_SESSION['error_message']); ?>
            </div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>

        <a href="index.php?page=create_game" class="btn-add">Tambah Data Game Baru</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Judul Game</th>
                    <th>Link Ikon</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($games)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">Belum ada data game yang ditambahkan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($games as $game): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($game['game_id']); ?></td>
                            <td><?php echo htmlspecialchars($game['title']); ?></td>
                            <td><a href="<?php echo htmlspecialchars($game['icon_link']); ?>" target="_blank">Lihat Ikon</a></td>
                            <td><?php echo formatRupiah($game['price']); ?></td>
                            <td class="action-links">
                                <a href="index.php?page=edit_game&id=<?php echo $game['game_id']; ?>" class="edit-link">Ubah</a>

                                <a href="index.php?page=delete_game&id=<?php echo $game['game_id']; ?>" 
                                   class="delete-link" 
                                   onclick="return confirm('Anda yakin ingin menghapus game <?php echo htmlspecialchars($game['title']); ?>? Aksi ini tidak dapat dibatalkan.')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>
