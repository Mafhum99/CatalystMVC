<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Catalyst') ?></title>
    <link rel="stylesheet" href="<?= basePath() ?>/public/assets/css/style.css">
</head>
<body>
    <!-- Header / Navigation -->
    <header class="header">
        <nav class="navbar">
            <a href="<?= basePath() ?>/" class="brand">Catalyst</a>
            <ul class="nav-links">
                <li><a href="<?= basePath() ?>/">Home</a></li>
                <li><a href="<?= basePath() ?>/about">About</a></li>
                <li><a href="<?= basePath() ?>/manual">Manual</a></li>
                <?php if (isLoggedIn()): ?>
                    <li><a href="<?= basePath() ?>/admin/dashboard">Dashboard</a></li>
                    <li><a href="<?= basePath() ?>/logout">Logout</a></li>
                <?php else: ?>
                    <li><a href="<?= basePath() ?>/login">Login</a></li>
                    <li><a href="<?= basePath() ?>/register">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="main container">
        <?php include $content; ?>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> Catalyst - PHP Native MVC. All rights reserved.</p>
        </div>
    </footer>

    <script src="<?= basePath() ?>/public/assets/js/script.js"></script>
</body>
</html>
