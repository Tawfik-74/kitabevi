<nav class="sidebar" aria-label="<?= e(t('a11y.side_menu')) ?>">
    <h2 class="side-title"><?= e(t('menu.categories')) ?></h2>
    <ul>
        <?php foreach ($categories as $cat): ?>
            <li>
                <a href="category.php?c=<?= e($cat) ?>" class="<?= active('cat-' . $cat, $active ?? '') ?>">
                    <?= icon($cat) ?>
                    <span class="label"><?= e(t('cat.' . $cat)) ?></span>
                    <span class="badge" aria-label="<?= (int) ($categoryCounts[$cat] ?? 0) ?> <?= e(t('a11y.books')) ?>"><?= (int) ($categoryCounts[$cat] ?? 0) ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <h2 class="side-title"><?= e(t('menu.pages')) ?></h2>
    <ul>
        <li><a href="index.php" class="<?= active('home', $active ?? '') ?>"><?= icon('home') ?><span class="label"><?= e(t('nav.home')) ?></span></a></li>
        <li><a href="book.php" class="<?= active('book', $active ?? '') ?>"><?= icon('info') ?><span class="label"><?= e(t('nav.book_detail')) ?></span></a></li>
        <li><a href="panes.php"><?= icon('grid') ?><span class="label"><?= e(t('nav.panes')) ?></span></a></li>
        <li><a href="contact.php" class="<?= active('contact', $active ?? '') ?>"><?= icon('mail') ?><span class="label"><?= e(t('nav.contact')) ?></span></a></li>
        <?php if (!$auth->check()): ?>
            <li><a href="register.php" class="<?= active('register', $active ?? '') ?>"><?= icon('user-plus') ?><span class="label"><?= e(t('nav.register')) ?></span></a></li>
        <?php endif; ?>
    </ul>
</nav>
