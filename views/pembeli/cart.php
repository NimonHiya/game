<?php 
if (!isLoggedIn()) {
    redirect('index.php?page=login');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja Anda</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #eef1f5; margin: 0; padding: 0; }
        .header { background-color: #222; color: white; padding: 18px 35px; font-size: 1.1em; }
        .header a { color: white; text-decoration: none; }
        .container { width: 90%; max-width: 900px; margin: 35px auto; padding: 25px; background: white; border-radius: 10px; box-shadow: 0 3px 6px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; font-size: 1.6em; border-bottom: 2px solid #222; padding-bottom: 12px; }

        .cart-item { display: flex; align-items: center; padding: 18px 0; border-bottom: 1px solid #ddd; }
        .cart-item:last-child { border-bottom: none; }

        .item-details { flex-grow: 1; }
        .item-details h4 { margin: 0 0 6px 0; font-size: 1.2em; }
        .item-details p { margin: 0; color: #666; }

        .item-price { font-weight: bold; color: #009245; width: 140px; text-align: right; font-size: 1.1em; }
        
        .item-remove a { display: inline-block; padding: 6px 10px; color: white; background-color: #d62828; text-decoration: none; border-radius: 4px; font-size: 0.9em; }
        .item-remove a:hover { background-color: #b71d1d; }

        .cart-summary { text-align: right; margin-top: 30px; padding-top: 20px; border-top: 2px solid #222; }
        .cart-summary h3 { margin: 0; font-size: 1.3em; }

        .total-price { font-size: 1.8em; color: #0056b3; font-weight: bold; margin-top: 10px; }

        .btn-checkout { 
            display: inline-block;
            padding: 14px 28px;
            background-color: #0056b3;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 1.15em;
            margin-top: 20px;
        }
        .btn-checkout:hover { background-color: #003d80; }

        .alert-message { padding: 12px; border-radius: 6px; margin-bottom: 20px; text-align: center; }
        .alert-success { background-color: #d4edda; color: #155724; }
        .alert-error { background-color: #f8d7da; color: #721c24; }

        .empty-box { text-align: center; padding: 50px 0; font-size: 1.3em; color: #444; }
    </style>
</head>
<body>

    <div class="header">
        <a href="index.php">← Lanjutkan Belanja</a>
    </div>

    <div class="container">
        <h2>Keranjang Belanja Anda</h2>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert-message alert-success">
                <?php echo htmlspecialchars($_SESSION['success_message']); ?>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert-message alert-error">
                <?php echo htmlspecialchars($_SESSION['error_message']); ?>
            </div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>

        <?php if (empty($cartItems)): ?>
            <div class="empty-box">
                Keranjang Anda kosong. Silakan tambah game favorit Anda.
            </div>
        <?php else: ?>

            <?php foreach ($cartItems as $item): ?>
                <div class="cart-item">
                    <div class="item-details">
                        <h4><?php echo htmlspecialchars($item['game_title']); ?></h4>
                        <p>Harga saat ditambahkan: <?php echo formatRupiah($item['price_at_addition']); ?></p>
                    </div>

                    <div class="item-price">
                        <?php echo formatRupiah($item['price_at_addition']); ?>
                    </div>

                    <div class="item-remove">
                        <a href="index.php?page=remove_from_cart&item_id=<?php echo $item['item_id']; ?>"
                           onclick="return confirm('Hapus item ini?')">
                           Hapus
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="cart-summary">
                <h3>Total Belanja</h3>
                <div class="total-price"><?php echo formatRupiah($totalAmount); ?></div>

                <a href="index.php?page=checkout" class="btn-checkout">
                    Lanjutkan ke Pembayaran
                </a>
            </div>

        <?php endif; ?>
    </div>

</body>
</html>
