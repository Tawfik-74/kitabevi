<!DOCTYPE html>
<html lang="<?= e($language->current()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(t('cat.' . $category)) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/theme.js"></script>
</head>
<body class="frame-page frame-<?= e($category) ?>">
    <div class="frame-head">
        <h3><?= e(t('cat.' . $category)) ?></h3>
        <a href="index.php" target="_top"><?= icon('home', 16) ?> <?= e(t('nav.home')) ?></a>
    </div>
    <div class="frame-list">
        <?php foreach ($books as $book): ?>
            <a class="frame-item" href="book.php?id=<?= (int) $book['id'] ?>" target="_top">
                <img src="<?= e($book['cover']) ?>" alt="" width="50" height="75">
                <span>
                    <b><?= e($book['title']) ?></b><br>
                    <i><?= e($book['author']) ?></i><br>
                    <?php if ($book['old_price'] !== null): ?><s><?= money($book['old_price']) ?></s> <?php endif; ?>
                    <strong><?= money($book['price']) ?></strong>
                </span>
            </a>
        <?php endforeach; ?>
    </div>
</body>
</html>
