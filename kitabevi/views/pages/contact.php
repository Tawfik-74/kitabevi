<?php
$chosenSubject = $_POST['subject'] ?? '';
$chosenMethod  = $_POST['contact_method'] ?? 'email';
?>
<h2><?= e(t('contact.title')) ?></h2>
<hr>
<p class="lead"><?= e(t('contact.intro')) ?></p>

<?php if ($sent): ?>
    <div class="alert success" role="status"><?= icon('check') ?> <?= e(t('contact.sent')) ?></div>
<?php endif; ?>

<?php if ($errors): ?>
    <div class="alert error" role="alert"><?= e(t('form.fix_errors')) ?></div>
<?php endif; ?>

<form class="form-box wide" method="post" action="contact.php" novalidate>
    <fieldset class="colored-frame">
        <legend><?= e(t('contact.form')) ?></legend>

        <div class="form-row">
            <div class="field">
                <label for="c-name"><?= e(t('form.full_name')) ?> <span class="req" aria-hidden="true">*</span></label>
                <input type="text" id="c-name" name="name" value="<?= old('name') ?>" autocomplete="name" required<?= invalid($errors, 'name') ?>>
                <?= field_error($errors, 'name') ?>
            </div>
            <div class="field">
                <label for="c-email"><?= e(t('form.email')) ?> <span class="req" aria-hidden="true">*</span></label>
                <input type="email" id="c-email" name="email" value="<?= old('email') ?>" autocomplete="email" required<?= invalid($errors, 'email') ?>>
                <?= field_error($errors, 'email') ?>
            </div>
        </div>

        <div class="form-row">
            <div class="field">
                <label for="c-phone"><?= e(t('form.phone')) ?></label>
                <input type="tel" id="c-phone" name="phone" value="<?= old('phone') ?>" autocomplete="tel">
                <span class="help"><?= e(t('help.phone')) ?></span>
            </div>
            <div class="field">
                <label for="c-subject"><?= e(t('form.subject')) ?> <span class="req" aria-hidden="true">*</span></label>
                <select id="c-subject" name="subject" required<?= invalid($errors, 'subject') ?>>
                    <option value=""><?= e(t('form.choose')) ?></option>
                    <?php foreach ($subjects as $subject): ?>
                        <option value="<?= e($subject) ?>" <?= $chosenSubject === $subject ? 'selected' : '' ?>><?= e(t('subject.' . $subject)) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= field_error($errors, 'subject') ?>
            </div>
        </div>

        <div class="form-row">
            <fieldset class="choice-group"<?= invalid($errors, 'contact_method') ?>>
                <legend><?= e(t('form.contact_method')) ?> <span class="req" aria-hidden="true">*</span></legend>
                <?php foreach ($methods as $method): ?>
                    <label class="choice"><input type="radio" name="contact_method" value="<?= e($method) ?>" <?= $chosenMethod === $method ? 'checked' : '' ?>> <?= e(t('method.' . $method)) ?></label>
                <?php endforeach; ?>
                <?= field_error($errors, 'contact_method') ?>
            </fieldset>
            <div class="choice-group">
                <label class="choice"><input type="checkbox" name="newsletter" value="1" <?= isset($_POST['newsletter']) ? 'checked' : '' ?>> <?= e(t('form.newsletter')) ?></label>
            </div>
        </div>

        <div class="field">
            <label for="c-message"><?= e(t('form.message')) ?> <span class="req" aria-hidden="true">*</span></label>
            <textarea id="c-message" name="message" rows="5" required<?= invalid($errors, 'message') ?>><?= old('message') ?></textarea>
            <?= field_error($errors, 'message') ?>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn"><?= icon('mail') ?> <?= e(t('contact.button')) ?></button>
            <button type="reset" class="btn btn-ghost"><?= e(t('form.reset')) ?></button>
        </div>
    </fieldset>
</form>

<h3><?= e(t('contact.map')) ?></h3>
<iframe class="colored-iframe map" src="https://maps.google.com/maps?q=Topkap%C4%B1%2C%20%C4%B0stanbul&amp;z=14&amp;output=embed"
        width="100%" height="300" loading="lazy" title="<?= e(t('contact.map')) ?>"></iframe>
