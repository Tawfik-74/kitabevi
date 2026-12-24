<?php
$action = 'admin-book.php' . ($editing ? '?id=' . (int) $id : '');
$val    = function (string $key) use ($form): string {
    return e((string) ($form[$key] ?? ''));
};
?>
<p><a href="admin.php#books" class="back-link"><?= icon('back', 16) ?> <?= e(t('admin.back')) ?></a></p>
<h2><?= icon($editing ? 'edit' : 'plus', 24) ?> <?= e($editing ? t('admin.edit_book') : t('admin.add_book')) ?></h2>
<hr>

<?php if ($errors): ?>
    <div class="alert error" role="alert"><?= e($errors['form'] ?? t('form.fix_errors')) ?></div>
<?php endif; ?>

<form class="form-box wide" method="post" action="<?= e($action) ?>" enctype="multipart/form-data" novalidate>
    <?= Csrf::field() ?>

    <div class="form-row">
    <?php foreach ($langs as $lang): ?>
        <fieldset class="colored-frame lang-frame">
            <legend><?= e(t('admin.lang_' . $lang)) ?></legend>
            <div class="field">
                <label for="b-title-<?= $lang ?>"><?= e(t('table.title')) ?> <span class="req" aria-hidden="true">*</span></label>
                <input type="text" id="b-title-<?= $lang ?>" name="title_<?= $lang ?>" lang="<?= $lang ?>" value="<?= $val('title_' . $lang) ?>" maxlength="200" required<?= invalid($errors, 'title_' . $lang) ?>>
                <?= field_error($errors, 'title_' . $lang) ?>
            </div>
            <div class="field">
                <label for="b-desc-<?= $lang ?>"><?= e(t('admin.description')) ?></label>
                <textarea id="b-desc-<?= $lang ?>" name="description_<?= $lang ?>" lang="<?= $lang ?>" rows="4"><?= $val('description_' . $lang) ?></textarea>
            </div>
        </fieldset>
    <?php endforeach; ?>
    </div>

    <fieldset class="colored-frame">
        <legend><?= e(t('admin.book_info')) ?></legend>

        <div class="form-row">
            <div class="field">
                <label for="b-author"><?= e(t('table.author')) ?> <span class="req" aria-hidden="true">*</span></label>
                <input type="text" id="b-author" name="author" value="<?= $val('author') ?>" maxlength="100" required<?= invalid($errors, 'author') ?>>
                <?= field_error($errors, 'author') ?>
            </div>
            <div class="field">
                <label for="b-category"><?= e(t('table.category')) ?> <span class="req" aria-hidden="true">*</span></label>
                <select id="b-category" name="category" required<?= invalid($errors, 'category') ?>>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= e($cat) ?>" <?= $form['category'] === $cat ? 'selected' : '' ?>><?= e(t('cat.' . $cat)) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= field_error($errors, 'category') ?>
            </div>
        </div>

        <div class="form-row">
            <div class="field">
                <label for="b-price"><?= e(t('table.price')) ?> (₺) <span class="req" aria-hidden="true">*</span></label>
                <input type="number" id="b-price" name="price" value="<?= $val('price') ?>" min="0" step="0.01" inputmode="decimal" required<?= invalid($errors, 'price') ?>>
                <?= field_error($errors, 'price') ?>
            </div>
            <div class="field">
                <label for="b-old"><?= e(t('admin.old_price')) ?> (₺)</label>
                <input type="number" id="b-old" name="old_price" value="<?= $val('old_price') ?>" min="0" step="0.01" inputmode="decimal"<?= invalid($errors, 'old_price') ?>>
                <span class="help"><?= e(t('help.old_price')) ?></span>
                <?= field_error($errors, 'old_price') ?>
            </div>
            <div class="field">
                <label for="b-stock"><?= e(t('admin.stock')) ?> <span class="req" aria-hidden="true">*</span></label>
                <input type="number" id="b-stock" name="stock" value="<?= $val('stock') ?>" min="0" step="1" inputmode="numeric" required<?= invalid($errors, 'stock') ?>>
                <?= field_error($errors, 'stock') ?>
            </div>
        </div>

        <div class="form-row">
            <div class="field">
                <label for="b-date"><?= e(t('table.date')) ?> <span class="req" aria-hidden="true">*</span></label>
                <input type="date" id="b-date" name="publish_date" value="<?= $val('publish_date') ?>" required<?= invalid($errors, 'publish_date') ?>>
                <?= field_error($errors, 'publish_date') ?>
            </div>
            <div class="field">
                <label for="b-link"><?= e(t('admin.author_link')) ?> <span class="req" aria-hidden="true">*</span></label>
                <input type="url" id="b-link" name="author_link" value="<?= $val('author_link') ?>" placeholder="https://" required<?= invalid($errors, 'author_link') ?>>
                <?= field_error($errors, 'author_link') ?>
            </div>
        </div>

        <div class="cover-field">
            <?php if ($cover !== ''): ?>
                <img src="<?= e($cover) ?>" alt="<?= e(t('admin.current_cover')) ?>" width="90" height="135">
            <?php endif; ?>
            <div class="field">
                <label for="b-cover"><?= e($editing ? t('admin.change_cover') : t('admin.cover')) ?><?= $editing ? '' : ' <span class="req" aria-hidden="true">*</span>' ?></label>
                <input type="file" id="b-cover" name="cover" accept="image/jpeg,image/png,image/webp"<?= invalid($errors, 'cover') ?>>
                <span class="help"><?= e(t('help.cover')) ?></span>
                <?= field_error($errors, 'cover') ?>
            </div>
        </div>
    </fieldset>

    <fieldset class="colored-frame">
        <legend><?= e(t('admin.publisher_info')) ?></legend>
        <div class="form-row">
            <div class="field">
                <label for="b-pub"><?= e(t('table.publisher')) ?> <span class="req" aria-hidden="true">*</span></label>
                <input type="text" id="b-pub" name="publisher" value="<?= $val('publisher') ?>" maxlength="100" required<?= invalid($errors, 'publisher') ?>>
                <?= field_error($errors, 'publisher') ?>
            </div>
            <div class="field">
                <label for="b-phone"><?= e(t('book.phone')) ?> <span class="req" aria-hidden="true">*</span></label>
                <input type="tel" id="b-phone" name="publisher_phone" value="<?= $val('publisher_phone') ?>" maxlength="30" required<?= invalid($errors, 'publisher_phone') ?>>
                <?= field_error($errors, 'publisher_phone') ?>
            </div>
        </div>
        <div class="field">
            <label for="b-address"><?= e(t('book.address')) ?> <span class="req" aria-hidden="true">*</span></label>
            <textarea id="b-address" name="publisher_address" rows="2" required<?= invalid($errors, 'publisher_address') ?>><?= $val('publisher_address') ?></textarea>
            <?= field_error($errors, 'publisher_address') ?>
        </div>
    </fieldset>

    <div class="form-actions">
        <button type="submit"><?= icon('check', 16) ?> <?= e($editing ? t('admin.save_changes') : t('admin.add_book')) ?></button>
        <a class="btn btn-ghost" href="admin.php#books"><?= e(t('admin.cancel')) ?></a>
    </div>
</form>
