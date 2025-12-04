<?php 
// Variabel $transactionId dan $error tersedia dari TransactionController

if (!isLoggedIn()) {
    redirect('index.php?page=login');
}

// Di dunia nyata, Anda harus mengambil detail transaksi di sini
// $transaction_data = ... 
$dummy_total = formatRupiah(55000 + 99000); // Contoh dummy total
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Bukti Pembayaran</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f8f9fa; margin: 0; padding: 0; }
        .header { background-color: #dc3545; color: white; padding: 15px 30px; }
        .container { width: 50%; margin: 30px auto; padding: 25px; background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); }
        h2 { border-bottom: 2px solid #dc3545; padding-bottom: 10px; margin-bottom: 20px; }
        .instruction { background-color: #ffc107; padding: 15px; border-radius: 4px; margin-bottom: 20px; font-weight: bold; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #333; }
        input[type="text"] { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-submit { padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        .alert-error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Upload Bukti Pembayaran</h1>
    </div>

    <div class="container">
        <h2>Konfirmasi Pembayaran Anda</h2>
        
        <?php if (!empty($error)): ?>
            <div class="alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="instruction">
            <p>ID Transaksi Anda: **#<?php echo htmlspecialchars($transactionId); ?>**</p>
            <p>Total yang Harus Dibayar: **(Silakan ambil dari database)**</p>
            <p>Transfer ke Rekening: **Bank XXXXXXXXX (A/N Admin Game Store)**</p>
            <p>Jumlah Tepat: **(Gunakan total yang tertera di transaksi Anda)**</p>
        </div>
        
        <form method="POST" action="index.php?page=payment_proof&transaction_id=<?php echo htmlspecialchars($transactionId); ?>">
            
            <div>
                <label for="proof_link">Link Bukti Pembayaran (URL Gambar/Cloud) <span style="color:red;">*</span></label>
                <input type="text" id="proof_link" name="proof_link" 
                       placeholder="Contoh: https://imgur.com/buktitransfer123.jpg" required>
            </div>

            <button type="submit" class="btn-submit">Kirim Bukti Pembayaran</button>
            <a href="index.php" style="margin-left: 10px;">Kembali ke Home</a>
        </form>
    </div>

</body>
</html>