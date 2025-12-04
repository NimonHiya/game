<?php
// Header partial: expects $is_logged_in and $is_admin to be available
?>
<header class="site-header">
    <div class="site-brand">
        <a href="index.php" class="brand-link">🎮 <span class="brand-name">Game Store</span></a>
    </div>
    <nav class="site-nav">
        <a href="index.php?page=home" class="nav-link">Home</a>
        <?php if ($is_admin): ?>
            <a href="index.php?page=admin_dashboard" class="nav-link">Dashboard</a>
            <a href="index.php?page=manage_games" class="nav-link">Manage Games</a>
        <?php endif; ?>
        <?php if ($is_logged_in && !$is_admin): ?>
            <a href="index.php?page=cart" class="nav-link">🛒 Cart</a>
        <?php endif; ?>

        <div class="nav-right">
            <?php if ($is_logged_in): ?>
                <span class="nav-user">Halo, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="index.php?page=logout" class="btn btn-ghost">Logout</a>
            <?php else: ?>
                <a href="index.php?page=login" class="btn btn-primary">Login</a>
                <a href="index.php?page=register" class="btn btn-ghost">Register</a>
            <?php endif; ?>
        </div>
    </nav>
</header>
