<!DOCTYPE html>
<html lang="<?= e($language->current()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php if (!empty($transition)): ?>
    <meta http-equiv="Page-Enter" content="revealTrans(Duration=1.0,Transition=12)">
    <meta http-equiv="Page-Exit" content="revealTrans(Duration=1.0,Transition=12)">
<?php endif; ?>
    <title><?= e($pageTitle) ?> | <?= e(t('site.name')) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap">

    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/theme.js"></script>
</head>
<body class="<?= !empty($transition) ? 'page-transition' : '' ?>">

<a class="skip-link" href="#main"><?= e(t('a11y.skip')) ?></a>

<div class="site">

    <?php require __DIR__ . '/partials/header.php'; ?>

    <div class="layout">
        <?php require __DIR__ . '/partials/sidebar.php'; ?>

        <main class="content" id="main" tabindex="-1">
            <?php require $pageFile; ?>
        </main>

        <?php if (empty($hideAside)): ?>
            <?php require __DIR__ . '/partials/aside.php'; ?>
        <?php endif; ?>
    </div>

    <?php require __DIR__ . '/partials/footer.php'; ?>

</div>

<script src="assets/js/image-map.js" defer></script>
<script src="assets/js/motion.js" defer></script>
</body>
</html>
