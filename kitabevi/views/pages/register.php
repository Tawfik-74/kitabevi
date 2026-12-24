<div class="auth-wrap">
    <h2><?= e(t('register.title')) ?></h2>
    <hr>
    <p class="lead"><?= e(t('register.intro')) ?></p>

    <?php if ($errors): ?>
        <div class="alert error" role="alert"><?= e(t('form.fix_errors')) ?></div>
    <?php endif; ?>

    <form class="form-box" method="post" action="register.php" novalidate>
        <fieldset class="colored-frame">
            <legend><?= e(t('register.title')) ?></legend>

            <div class="field">
                <label for="username"><?= e(t('form.username')) ?> <span class="req" aria-hidden="true">*</span></label>
                <input type="text" id="username" name="username" value="<?= old('username') ?>" autocomplete="username" required<?= invalid($errors, 'username') ?>>
                <span class="help"><?= e(t('help.username')) ?></span>
                <?= field_error($errors, 'username') ?>
            </div>

            <div class="field">
                <label for="full_name"><?= e(t('form.full_name')) ?> <span class="req" aria-hidden="true">*</span></label>
                <input type="text" id="full_name" name="full_name" value="<?= old('full_name') ?>" autocomplete="name" required<?= invalid($errors, 'full_name') ?>>
                <?= field_error($errors, 'full_name') ?>
            </div>

            <div class="field">
                <label for="email"><?= e(t('form.email')) ?> <span class="req" aria-hidden="true">*</span></label>
                <input type="email" id="email" name="email" value="<?= old('email') ?>" autocomplete="email" required<?= invalid($errors, 'email') ?>>
                <?= field_error($errors, 'email') ?>
            </div>

            <div class="field">
                <label for="password"><?= e(t('form.password')) ?> <span class="req" aria-hidden="true">*</span></label>
                <input type="password" id="password" name="password" autocomplete="new-password" required<?= invalid($errors, 'password') ?>>
                <span class="help"><?= e(t('help.password')) ?></span>
                <?= field_error($errors, 'password') ?>
            </div>

            <div class="field">
                <label for="password_confirm"><?= e(t('form.password_confirm')) ?> <span class="req" aria-hidden="true">*</span></label>
                <input type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" required<?= invalid($errors, 'password_confirm') ?>>
                <?= field_error($errors, 'password_confirm') ?>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn"><?= icon('user-plus') ?> <?= e(t('register.button')) ?></button>
                <button type="reset" class="btn btn-ghost"><?= e(t('form.reset')) ?></button>
            </div>
        </fieldset>
    </form>

    <p class="hint center"><?= e(t('register.have_account')) ?> <a href="login.php"><?= e(t('nav.login')) ?></a></p>
</div>
