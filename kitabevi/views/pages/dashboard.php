<h2><?= e(t('dash.welcome')) ?>, <?= e($auth->name()) ?></h2>
<hr>

<?php if ($flash): ?>
    <div class="alert <?= e($flash['type']) ?>" role="alert"><?= icon('info') ?> <?= e($flash['message']) ?></div>
<?php endif; ?>

<?php if ($auth->isAdmin()): ?>
    <div class="admin-callout">
        <?= icon('settings', 26) ?>
        <p><?= e(t('dash.admin_hint')) ?></p>
        <a class="btn" href="admin.php"><?= e(t('nav.admin')) ?></a>
    </div>
<?php endif; ?>

<form class="form2" action="#" onsubmit="return false;">
    <fieldset class="colored-frame">
        <legend><?= e(t('dash.profile')) ?></legend>
        <div class="form2-fields">
            <label><?= e(t('form.username')) ?>
                <input type="text" value="<?= e($profile['username']) ?>" readonly></label>
            <label><?= e(t('form.full_name')) ?>
                <input type="text" value="<?= e($profile['full_name']) ?>" readonly></label>
            <label><?= e(t('form.email')) ?>
                <input type="email" value="<?= e($profile['email']) ?>" readonly></label>
            <label><?= e(t('dash.member_since')) ?>
                <input type="date" value="<?= e(substr($profile['created_at'], 0, 10)) ?>" readonly></label>
            <label><?= e(t('admin.role')) ?>
                <input type="text" value="<?= e(t('role.' . $profile['role'])) ?>" readonly></label>
        </div>
    </fieldset>
</form>

<p><a class="btn" href="logout.php"><?= e(t('nav.logout')) ?></a></p>
