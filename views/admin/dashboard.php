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
    <title>Dashboard Admin - Game Store</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f4f5f7;
            font-family: Arial, sans-serif;
            color: #333;
        }

        .header {
            background: #212529;
            color: white;
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            margin: 0;
            font-size: 1.4rem;
        }

        .header a {
            color: #ffc107;
            text-decoration: none;
            margin-left: 20px;
            font-size: 0.95rem;
        }

        .content {
            max-width: 1100px;
            margin: 32px auto;
            background: white;
            padding: 32px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }

        .welcome {
            font-size: 1.3rem;
            padding-bottom: 16px;
            border-bottom: 1px solid #ddd;
            margin-bottom: 32px;
        }

        .quick-links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-top: 10px;
        }

        .card {
            background: #0d6efd;
            color: white;
            padding: 24px;
            border-radius: 10px;
            text-align: left;
            text-decoration: none;
            display: block;
            transition: 0.2s ease;
        }

        .card:hover {
            background: #0b5ed7;
            transform: translateY(-2px);
        }

        .card.red {
            background: #dc3545;
        }

        .card.red:hover {
            background: #c82333;
        }

        .card h3 {
            margin: 0 0 8px 0;
            font-size: 1.1rem;
        }

        .card p {
            margin: 0;
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .section-title {
            font-size: 1.1rem;
            margin-top: 40px;
            margin-bottom: 12px;
        }

        .stats p {
            margin: 4px 0;
            font-size: 0.95rem;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>Dashboard Admin</h1>
        <nav>
            <a href="index.php">Lihat Toko</a>
            <a href="index.php?page=logout">Logout</a>
        </nav>
    </div>

    <div class="content">
        
        <div class="welcome">
            Selamat datang, <?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?>. Panel ini tempat kamu ngatur semuanya.
        </div>

        <h2 class="section-title">Akses Cepat</h2>

        <div class="quick-links">
            
            <a href="index.php?page=manage_games" class="card">
                <h3>Kelola Game</h3>
                <p>Tambah dan ubah data game.</p>
            </a>

            <a href="index.php?page=confirm_purchase" class="card red">
                <h3>Konfirmasi Pembelian</h3>
                <p>Tinjau dan proses transaksi.</p>
            </a>

            <a href="index.php?page=reports" class="card">
                <h3>Laporan</h3>
                <p>Data penjualan dan transaksi.</p>
            </a>

            <a href="index.php?page=manage_users" class="card">
                <h3>Kelola Pengguna</h3>
                <p>Lihat atau hapus user.</p>
            </a>

        </div>

        <h2 class="section-title">Ringkasan</h2>

        <div class="stats">
            <p>Total Game: [0]</p>
            <p>Transaksi Pending: [0]</p>
        </div>

    </div>

</body>
</html>
