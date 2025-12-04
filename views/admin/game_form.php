<?php 
$is_edit = isset($game) && $game !== null;

$form_title = $is_edit 
    ? 'Ubah Data Game: ' . htmlspecialchars($game['title']) 
    : 'Tambah Game Baru';

$form_action = $is_edit 
    ? 'index.php?page=edit_game&id=' . htmlspecialchars($game['game_id']) 
    : 'index.php?page=create_game';

$data = $is_edit ? $game : $_POST;

$title = htmlspecialchars($data['title'] ?? '');
$description = htmlspecialchars($data['description'] ?? '');
$price = htmlspecialchars($data['price'] ?? 0);
$icon_link = htmlspecialchars($data['icon_link'] ?? '');
$itchio_link = htmlspecialchars($data['itchio_link'] ?? '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $form_title; ?></title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f4f5f7;
            font-family: Arial, sans-serif;
            color: #333;
        }

        .header {
            background: #0d6efd;
            color: white;
            padding: 16px 32px;
        }

        .header h1 {
            margin: 0;
            font-size: 1.3rem;
        }

        .container {
            max-width: 700px;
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
            border-bottom: 2px solid #0d6efd;
            font-size: 1.2rem;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 12px;
            border-radius: 6px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            margin-bottom: 18px;
            font-size: 0.95rem;
        }

        textarea {
            resize: vertical;
            height: 110px;
        }

        .btn-submit {
            background: #198754;
            color: white;
            padding: 12px 26px;
            border: none;
            border-radius: 6px;
            font-size: 0.95rem;
            cursor: pointer;
            margin-right: 10px;
            transition: 0.2s ease;
        }

        .btn-submit:hover {
            background: #157347;
            transform: translateY(-1px);
        }

        .btn-cancel {
            background: #6c757d;
            color: white;
            padding: 12px 26px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.95rem;
            transition: 0.2s ease;
        }

        .btn-cancel:hover {
            background: #5c636a;
        }

        small {
            display: block;
            margin-top: -12px;
            margin-bottom: 16px;
            font-size: 0.8rem;
            opacity: 0.8;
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
    </style>
</head>

<body>

    <div class="header">
        <h1>Manajemen Game</h1>
    </div>

    <div class="container">

        <h2><?php echo $form_title; ?></h2>

        <?php if (!empty($success)): ?>
            <div class="alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="<?php echo $form_action; ?>">

            <label for="title">Judul Game *</label>
            <input type="text" id="title" name="title" value="<?php echo $title; ?>" required>

            <label for="description">Deskripsi</label>
            <textarea id="description" name="description"><?php echo $description; ?></textarea>

            <label for="icon_link">Link Ikon/Gambar *</label>
            <input type="text" id="icon_link" name="icon_link" value="<?php echo $icon_link; ?>" required>
            <small>Gunakan link URL. Jika memakai gambar dari Itch.io juga boleh.</small>

            <label for="itchio_link">Link Itch.io (Opsional)</label>
            <input type="text" id="itchio_link" name="itchio_link" value="<?php echo $itchio_link; ?>">

            <label for="price">Harga (Rp) *</label>
            <input type="number" id="price" name="price" min="0" step="any" value="<?php echo $price; ?>" required>

            <button class="btn-submit" type="submit">
                <?php echo $is_edit ? 'Simpan Perubahan' : 'Tambah Game'; ?>
            </button>

            <a href="index.php?page=manage_games" class="btn-cancel">Batal</a>

        </form>
    </div>

</body>
</html>
