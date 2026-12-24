<aside class="ads" aria-label="<?= e(t('ads.title')) ?>">
    <h4 class="side-title"><?= icon('tag', 16) ?> <?= e(t('ads.title')) ?></h4>

    <?php foreach ($adBooks as $ad): ?>
        <a class="ad-card" href="book.php?id=<?= (int) $ad['id'] ?>">
            <img src="<?= e($ad['cover']) ?>" alt="" width="64" height="96" loading="lazy">
            <span class="ad-body">
                <span class="ad-badge">-<?= round((1 - $ad['price'] / $ad['old_price']) * 100) ?>%</span>
                <b><?= e($ad['title']) ?></b>
                <span class="ad-prices">
                    <s><?= money($ad['old_price']) ?></s>
                    <strong class="price"><?= money($ad['price']) ?></strong>
                </span>
            </span>
        </a>
    <?php endforeach; ?>

    <div class="info-box">
        <h5><?= icon('info', 16) ?> <?= e(t('aside.about_title')) ?></h5>
        <p><?= e(t('aside.about_text')) ?></p>
    </div>

    <div class="info-box">
        <h5><?= icon('truck', 16) ?> <?= e(t('aside.shipping_title')) ?></h5>
        <p><?= e(t('aside.shipping_text')) ?></p>
    </div>

    <div class="info-box">
        <h6><?= icon('clock', 16) ?> <?= e(t('aside.hours_title')) ?></h6>
        <p><?= e(t('aside.hours_text')) ?></p>
    </div>
</aside>
