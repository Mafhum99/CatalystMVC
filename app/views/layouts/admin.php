<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Admin') ?> - Catalyst</title>
    <link rel="stylesheet" href="<?= basePath() ?>/public/assets/css/style.css">
</head>
<body class="admin-body">
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <a href="<?= basePath() ?>/admin/dashboard">Catalyst Admin</a>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="<?= basePath() ?>/admin/dashboard" class="<?= ($active ?? '') === 'dashboard' ? 'active' : '' ?>">
                        📊 Dashboard
                    </a></li>
                    <li><a href="<?= basePath() ?>/admin/users" class="<?= ($active ?? '') === 'users' ? 'active' : '' ?>">
                        👥 Users
                    </a></li>
                    <li><a href="<?= basePath() ?>/admin/settings" class="<?= ($active ?? '') === 'settings' ? 'active' : '' ?>">
                        ⚙️ Settings
                    </a></li>
                    <li><hr></li>
                    <li><a href="<?= basePath() ?>/">🏠 Home</a></li>
                    <li><a href="<?= basePath() ?>/logout">🚪 Logout</a></li>
                </ul>
            </nav>
        </aside>

        <!-- Main Admin Content -->
        <div class="admin-content">
            <!-- Admin Header -->
            <header class="admin-header">
                <h1><?= e($title ?? 'Dashboard') ?></h1>
                <div class="user-info">
                    <span><?= e($_SESSION['user_name'] ?? 'Admin') ?></span>
                </div>
            </header>

            <!-- Flash Messages -->
            <?php if ($flash = getFlash()): ?>
                <div class="alert alert-<?= e($flash['type']) ?>">
                    <?= e($flash['message']) ?>
                </div>
            <?php endif; ?>

            <!-- Page Content -->
            <main class="admin-main">
                <?php include $content; ?>
            </main>
        </div>
    </div>
</body>
</html>
