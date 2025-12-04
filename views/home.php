<?php
$is_logged_in = isLoggedIn();
$is_admin = hasRole('admin');

require_once __DIR__ . '/../models/Game.php';

$gameModel = new Game();
$searchTerm = trim($_GET['search'] ?? '');
$games = $gameModel->getAllGames($searchTerm);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Game Digital - Home</title>
    <link rel="stylesheet" href="assets/styles/site.css">
    <style>
        .container { max-width: 1100px; margin: 24px auto; padding: 0 16px; }
        .search-bar { margin-bottom: 20px; display: flex; justify-content: center; }
    </style>
</head>
<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="container">

    <section class="hero">
        <h2 class="hero-title">Koleksi Game Terbaik</h2>
        <p class="hero-sub">Temukan game indie dan rilis eksklusif terbaik untuk PC.</p>
    </section>

    <div class="search-bar">
        <form method="GET" action="index.php" class="search-form">
            <input type="hidden" name="page" value="home">
            <input class="search-input" 
                   type="text" 
                   name="search" 
                   placeholder="Cari Game berdasarkan judul..." 
                   value="<?php echo htmlspecialchars($searchTerm); ?>">
            <button class="btn btn-primary" type="submit">Cari</button>
        </form>
    </div>

    <div class="game-list">

        <?php foreach ($games as $game): ?>

            <?php
            $gameId = (int) ($game['game_id'] ?? $game['id'] ?? 0);
            $title = htmlspecialchars($game['title'] ?? 'Tanpa Judul');
            $price = isset($game['price']) ? floatval($game['price']) : 0;
            $icon = $game['icon_link'] ?? $game['icon'] ?? '';

            if ($icon && filter_var($icon, FILTER_VALIDATE_URL)) {
                $iconUrl = $icon;
            } else {
                $iconUrl = $icon ? 'assets/images/' . $icon : 'https://via.placeholder.com/320x180?text=No+Image';
            }
            ?>

            <div class="game-card">
                <div class="game-media">
                    <img src="<?php echo htmlspecialchars($iconUrl); ?>" alt="<?php echo $title; ?>">
                </div>

                <h3 class="game-title"><?php echo $title; ?></h3>
                <p class="price"><?php echo formatRupiah($price); ?></p>

                <div class="game-actions">

                    <?php if ($is_admin == false): ?>
                        <a href="index.php?page=add_to_cart&game_id=<?php echo urlencode($gameId); ?>" 
                           class="btn btn-cta">
                           Tambahkan ke Cart
                        </a>
                    <?php else: ?>
                        <a href="index.php?page=edit_game&id=<?php echo urlencode($gameId); ?>" 
                           class="btn btn-ghost">
                           Ubah
                        </a>

                        <a href="index.php?page=delete_game&id=<?php echo urlencode($gameId); ?>" 
                           class="btn btn-danger"
                           onclick="return confirm('Yakin ingin hapus game ini?')">
                           Hapus
                        </a>
                    <?php endif; ?>

                </div>
            </div>

        <?php endforeach; ?>

    </div>

    <?php if (empty($games)): ?>
        <p style="text-align: center;">Tidak ada game yang ditemukan.</p>
    <?php endif; ?>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

</body>
</html>
