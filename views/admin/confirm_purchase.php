<?php 
if (!hasRole('admin')) {
    redirect('index.php?page=login');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pembelian - Admin</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f4f5f7;
            font-family: Arial, sans-serif;
            color: #333;
        }

        .header {
            background: #dc3545;
            color: white;
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header a {
            color: #ffc107;
            text-decoration: none;
            margin-left: 20px;
            font-size: 0.95rem;
        }

        .container {
            max-width: 1100px;
            margin: 32px auto;
            background: white;
            padding: 32px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }

        h2 {
            margin-top: 0;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #dc3545;
            font-size: 1.2rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
            font-size: 0.95rem;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e1e1e1;
        }

        th {
            background: #f1f1f1;
            font-weight: bold;
            border-bottom: 2px solid #ddd;
        }

        tr:hover {
            background: #fafafa;
        }

        .btn-confirm {
            display: inline-block;
            padding: 8px 16px;
            background: #198754;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            transition: 0.2s ease;
            font-size: 0.9rem;
        }

        .btn-confirm:hover {
            background: #157347;
        }

        .alert-success,
        .alert-error {
            padding: 12px 14px;
            border-radius: 6px;
            margin-bottom: 18px;
            font-size: 0.9rem;
        }

        .alert-success {
            background: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
        }

        .alert-error {
            background: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
        }

        .empty-row {
            text-align: center;
            padding: 24px;
            font-weight: bold;
            opacity: 0.7;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>Konfirmasi Pembelian</h1>
        <nav>
            <a href="index.php?page=admin_dashboard">Dashboard</a>
            <a href="index.php?page=logout">Logout</a>
        </nav>
    </div>

    <div class="container">

        <h2>Transaksi Menunggu Konfirmasi (Status PAID)</h2>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert-success"><?php echo htmlspecialchars($_SESSION['success_message']); ?></div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert-error"><?php echo htmlspecialchars($_SESSION['error_message']); ?></div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>ID Transaksi</th>
                    <th>Pembeli</th>
                    <th>Total</th>
                    <th>Tanggal</th>
                    <th>Bukti Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($transactions)): ?>
                    <tr>
                        <td colspan="6" class="empty-row">Tidak ada transaksi PAID.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($transactions as $trans): ?>
                        <tr>
                            <td>#<?php echo htmlspecialchars($trans['transaction_id']); ?></td>
                            <td><?php echo htmlspecialchars($trans['buyer_username']); ?></td>
                            <td><?php echo formatRupiah($trans['total_amount']); ?></td>
                            <td><?php echo htmlspecialchars($trans['transaction_date']); ?></td>
                            <td>
                                <a href="<?php echo htmlspecialchars($trans['payment_proof_link']); ?>" target="_blank">
                                    Lihat Bukti
                                </a>
                            </td>
                            <td>
                                <a href="index.php?page=confirm_transaction&id=<?php echo $trans['transaction_id']; ?>"
                                   class="btn-confirm"
                                   onclick="return confirm('Konfirmasi Transaksi #<?php echo htmlspecialchars($trans['transaction_id']); ?>?');">
                                    Konfirmasi
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <p style="margin-top: 24px; opacity: 0.8;">
            Status PAID berarti pembeli sudah mengunggah bukti. Setelah dikonfirmasi, status berubah menjadi CONFIRMED.
        </p>

    </div>

</body>
</html>
