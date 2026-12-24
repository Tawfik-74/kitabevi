<h2><?= e(t('book.title')) ?></h2>
<hr>

<form class="form1" method="get" action="book.php">
    <span class="step">Form 1</span>
    <label for="id"><?= e(t('book.choose')) ?></label>
    <select name="id" id="id">
        <?php foreach ($allBooks as $item): ?>
            <option value="<?= (int) $item['id'] ?>" <?= (int) $item['id'] === (int) $book['id'] ? 'selected' : '' ?>>
                <?= e($item['title']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn"><?= e(t('book.show')) ?></button>
</form>

<form class="form2" action="#" onsubmit="return false;">
    <fieldset class="colored-frame">
        <legend>Form 2 — <?= e(t('book.form2')) ?></legend>

        <div class="form2-body">
            <div class="form2-image">
                <img src="<?= e($book['cover']) ?>" alt="<?= e($book['title']) ?>" width="180" height="270">
            </div>

            <div class="form2-fields">
                <label><?= e(t('table.title')) ?> <small>(<?= e(t('type.text')) ?>)</small>
                    <input type="text" value="<?= e($book['title']) ?>" readonly></label>

                <label><?= e(t('table.author')) ?> <small>(<?= e(t('type.text')) ?>)</small>
                    <input type="text" value="<?= e($book['author']) ?>" readonly></label>

                <label><?= e(t('table.category')) ?> <small>(<?= e(t('type.text')) ?>)</small>
                    <input type="text" value="<?= e(t('cat.' . $book['category'])) ?>" readonly></label>

                <label><?= e(t('table.price')) ?> <small>(<?= e(t('type.number')) ?>)</small>
                    <input type="number" step="0.01" value="<?= e($book['price']) ?>" readonly></label>

                <label><?= e(t('table.old_price')) ?> <small>(<?= e(t('type.number')) ?>)</small>
                    <input type="number" step="0.01" value="<?= e($book['old_price'] ?? '') ?>" readonly></label>

                <label><?= e(t('book.stock')) ?> <small>(<?= e(t('type.number')) ?>)</small>
                    <input type="number" value="<?= (int) $book['stock'] ?>" readonly></label>

                <label><?= e(t('table.date')) ?> <small>(<?= e(t('type.date')) ?>)</small>
                    <input type="date" value="<?= e($book['publish_date']) ?>" readonly></label>

                <label><?= e(t('table.publisher')) ?> <small>(<?= e(t('type.text')) ?>)</small>
                    <input type="text" value="<?= e($book['publisher']) ?>" readonly></label>

                <label><?= e(t('book.address')) ?> <small>(<?= e(t('type.address')) ?>)</small>
                    <textarea rows="2" readonly><?= e($book['publisher_address']) ?></textarea></label>

                <label><?= e(t('book.phone')) ?> <small>(<?= e(t('type.phone')) ?>)</small>
                    <input type="tel" value="<?= e($book['publisher_phone']) ?>" readonly></label>

                <label class="full"><?= e(t('book.description')) ?> <small>(<?= e(t('type.text')) ?>)</small>
                    <textarea rows="3" readonly><?= e($book['description']) ?></textarea></label>
            </div>
        </div>
    </fieldset>
</form>

<p class="book-links">
    <a class="btn btn-ghost" href="tel:<?= e(str_replace(' ', '', $book['publisher_phone'])) ?>"><?= icon('phone', 16) ?> <?= e(t('book.call')) ?></a>
    <a class="btn btn-ghost" href="<?= e($book['author_link']) ?>" target="_blank" rel="noopener"><?= icon('external', 16) ?> <?= e(t('book.about_author')) ?></a>
    <a class="btn btn-ghost" href="category.php?c=<?= e($book['category']) ?>"><?= icon($book['category'], 16) ?> <?= e(t('cat.' . $book['category'])) ?></a>
</p>
