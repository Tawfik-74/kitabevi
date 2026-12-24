<div class="auth-wrap">
    <h2><?= e(t('login.title')) ?></h2>
    <hr>
    <p class="lead"><?= e(t('login.intro')) ?></p>

    <?php if ($registered): ?>
        <div class="alert success" role="status"><?= icon('check') ?> <?= e(t('register.success')) ?></div>
    <?php endif; ?>

    <?php if (isset($errors['login'])): ?>
        <div class="alert error" role="alert"><?= e($errors['login']) ?></div>
    <?php endif; ?>

    <form class="form-box" method="post" action="login.php" novalidate>
        <fieldset class="colored-frame">
            <legend><?= e(t('login.title')) ?></legend>

            <div class="field">
                <label for="username"><?= e(t('form.username')) ?></label>
                <input type="text" id="username" name="username" value="<?= old('username') ?>" autocomplete="username"<?= invalid($errors, 'username') ?>>
                <?= field_error($errors, 'username') ?>
            </div>

            <div class="field">
                <label for="password"><?= e(t('form.password')) ?></label>
                <input type="password" id="password" name="password" autocomplete="current-password"<?= invalid($errors, 'password') ?>>
                <?= field_error($errors, 'password') ?>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-block"><?= icon('login') ?> <?= e(t('login.button')) ?></button>
            </div>
        </fieldset>
    </form>

    <p class="hint center"><?= e(t('login.no_account')) ?> <a href="register.php"><?= e(t('nav.register')) ?></a></p>
</div>
