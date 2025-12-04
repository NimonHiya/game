<?php 
// Variabel $cartItems dan $totalAmount tersedia dari TransactionController

if (!isLoggedIn()) {
    redirect('index.php?page=login');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout & Ringkasan Pembayaran</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f8f9fa; margin: 0; padding: 0; }
        .header { background-color: #007bff; color: white; padding: 15px 30px; }
        .container { width: 70%; margin: 30px auto; padding: 25px; background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); }
        h2 { border-bottom: 2px solid #007bff; padding-bottom: 10px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table th, table td { border: 1px solid #dee2e6; padding: 12px; text-align: left; }
        table th { background-color: #e9ecef; }
        .total-row td { font-weight: bold; font-size: 1.1em; background-color: #fff3cd; }
        .payment-info { border: 1px dashed #007bff; padding: 15px; border-radius: 4px; margin-bottom: 20px; }
        .btn-process { padding: 12px 25px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 1.1em; display: block; width: 100%; text-align: center; }
        .btn-process:hover { background-color: #1e7e34; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Proses Pembelian</h1>
    </div>

    <div class="container">
        <h2>Ringkasan Pesanan</h2>

        <table>
            <thead>
                <tr>
                    <th>Game</th>
                    <th>Harga Satuan</th>
                    <th>Kuantitas</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php $subtotal_sum = 0; ?>
                <?php foreach ($cartItems as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['game_title']); ?></td>
                    <td><?php echo formatRupiah($item['price_at_addition']); ?></td>
                    <td>1</td>
                    <td><?php echo formatRupiah($item['price_at_addition']); ?></td>
                    <?php $subtotal_sum += $item['price_at_addition']; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="3">Total Pembayaran</td>
                    <td><?php echo formatRupiah($totalAmount); ?></td>
                </tr>
            </tfoot>
        </table>

        <div class="payment-info">
            <h4>Informasi Pembayaran</h4>
            <p>Silakan klik **Bayar Sekarang** untuk membuat ID Transaksi unik.</p>
            <p>Setelah itu, Anda akan diarahkan ke halaman Upload Bukti Pembayaran.</p>
        </div>

        <form method="POST" action="index.php?page=checkout">
            <button type="submit" class="btn-process">Bayar Sekarang (Buat Transaksi)</button>
        </form>
        
    </div>

</body>
</html>