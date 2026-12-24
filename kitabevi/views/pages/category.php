<p class="eyebrow"><?= icon($category, 16) ?> <?= e(t('menu.categories')) ?></p>
<h2><?= e(t('cat.' . $category)) ?></h2>
<hr>
<p class="lead"><?= e(t('catdesc.' . $category)) ?></p>

<div class="card-grid">
    <?php foreach ($books as $book): ?>
        <article class="book-card">
            <a class="cover-link" href="book.php?id=<?= (int) $book['id'] ?>" tabindex="-1" aria-hidden="true">
                <img src="<?= e($book['cover']) ?>" alt="" width="150" height="225">
                <?php if ($book['old_price'] !== null): ?>
                    <span class="card-badge">-<?= round((1 - $book['price'] / $book['old_price']) * 100) ?>%</span>
                <?php endif; ?>
            </a>
            <h3><a href="book.php?id=<?= (int) $book['id'] ?>"><?= e($book['title']) ?></a></h3>
            <p class="author"><i><?= e($book['author']) ?></i></p>
            <p class="desc"><?= e($book['description']) ?></p>
            <p class="prices">
                <?php if ($book['old_price'] !== null): ?><s><?= money($book['old_price']) ?></s><?php endif; ?>
                <b class="price"><?= money($book['price']) ?></b>
            </p>
        </article>
    <?php endforeach; ?>
</div>
