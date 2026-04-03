<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Auth') ?> - Catalyst</title>
    <link rel="stylesheet" href="<?= basePath() ?>/public/assets/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-box">
            <div class="auth-brand">
                <a href="<?= basePath() ?>/">Catalyst</a>
            </div>

            <!-- Flash Messages -->
            <?php if ($flash = getFlash()): ?>
                <div class="alert alert-<?= e($flash['type']) ?>">
                    <?= e($flash['message']) ?>
                </div>
            <?php endif; ?>

            <!-- Auth Content -->
            <?php include $content; ?>
        </div>
    </div>
</body>
</html>
