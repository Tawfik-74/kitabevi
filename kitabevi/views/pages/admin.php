<?php
$confirm = e(t('admin.confirm_delete'));
?>
<h2><?= icon('settings', 24) ?> <?= e(t('admin.title')) ?></h2>
<hr>
<p class="lead"><?= e(t('admin.intro')) ?></p>

<?php if ($flash): ?>
    <div class="alert <?= e($flash['type']) ?>" role="status">
        <?= icon($flash['type'] === 'success' ? 'check' : 'info') ?> <?= e($flash['message']) ?>
    </div>
<?php endif; ?>

<div class="stats">
    <a class="stat" href="#books"><?= icon('book', 26) ?><span class="stat-num"><?= (int) $stats['books'] ?></span><span class="stat-label"><?= e(t('admin.stat_books')) ?></span></a>
    <a class="stat" href="#members"><?= icon('users', 26) ?><span class="stat-num"><?= (int) $stats['members'] ?></span><span class="stat-label"><?= e(t('admin.stat_members')) ?></span></a>
    <a class="stat" href="#messages"><?= icon('mail', 26) ?><span class="stat-num"><?= (int) $stats['messages'] ?></span><span class="stat-label"><?= e(t('admin.stat_messages')) ?></span></a>
</div>

<div class="section-head" id="books">
    <h3><?= e(t('admin.books')) ?></h3>
    <a class="btn btn-small" href="admin-book.php"><?= icon('plus', 16) ?> <?= e(t('admin.add_book')) ?></a>
</div>
<div class="table-wrap">
<table class="book-table admin-table" border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr>
            <th><?= e(t('table.cover')) ?></th>
            <th><?= e(t('table.title')) ?></th>
            <th><?= e(t('table.category')) ?></th>
            <th><?= e(t('table.price')) ?></th>
            <th><?= e(t('admin.stock')) ?></th>
            <th><?= e(t('admin.actions')) ?></th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($books as $book): ?>
        <tr>
            <td valign="bottom"><img src="<?= e($book['cover']) ?>" alt="" width="40" height="60" loading="lazy"></td>
            <td valign="bottom"><b><a class="title-link" href="book.php?id=<?= (int) $book['id'] ?>"><?= e($book['title']) ?></a></b><br><i class="muted"><?= e($book['author']) ?></i></td>
            <td valign="bottom"><?= e(t('cat.' . $book['category'])) ?></td>
            <td valign="bottom" nowrap><?= e(money($book['price'])) ?></td>
            <td valign="bottom"><?= (int) $book['stock'] ?></td>
            <td valign="bottom">
                <div class="row-actions">
                    <a class="btn btn-small btn-ghost" href="admin-book.php?id=<?= (int) $book['id'] ?>"><?= icon('edit', 16) ?> <?= e(t('admin.edit')) ?></a>
                    <form method="post" action="admin.php" onsubmit="return confirm('<?= $confirm ?>');">
                        <?= Csrf::field() ?>
                        <input type="hidden" name="action" value="delete_book">
                        <input type="hidden" name="id" value="<?= (int) $book['id'] ?>">
                        <button type="submit" class="btn btn-small btn-danger" aria-label="<?= e(t('admin.delete')) ?>: <?= e($book['title']) ?>"><?= icon('trash', 16) ?> <?= e(t('admin.delete')) ?></button>
                    </form>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

<h3 id="messages"><?= e(t('dash.messages')) ?> (<?= count($messages) ?>)</h3>
<?php if (!$messages): ?>
    <p class="hint"><?= e(t('dash.no_messages')) ?></p>
<?php else: ?>
<div class="table-wrap">
<table class="book-table admin-table" border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr>
            <th><?= e(t('table.date')) ?></th>
            <th><?= e(t('form.full_name')) ?></th>
            <th><?= e(t('form.email')) ?> / <?= e(t('form.phone')) ?></th>
            <th><?= e(t('form.subject')) ?></th>
            <th><?= e(t('form.message')) ?></th>
            <th><?= e(t('admin.actions')) ?></th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($messages as $msg): ?>
        <tr>
            <td valign="bottom" nowrap><?= e(show_date($msg['created_at'])) ?></td>
            <td valign="bottom"><b><?= e($msg['name']) ?></b></td>
            <td valign="bottom"><i><a href="mailto:<?= e($msg['email']) ?>"><?= e($msg['email']) ?></a></i><?= $msg['phone'] !== '' ? '<br>' . e($msg['phone']) : '' ?></td>
            <td valign="bottom"><u><?= e(t('subject.' . $msg['subject'])) ?></u><br><small class="muted"><?= e(t('method.' . $msg['contact_method'])) ?><?= $msg['newsletter'] ? ' · ' . e(t('form.newsletter')) : '' ?></small></td>
            <td valign="bottom"><?= nl2br(e($msg['message'])) ?></td>
            <td valign="bottom">
                <form method="post" action="admin.php" onsubmit="return confirm('<?= $confirm ?>');">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="action" value="delete_message">
                    <input type="hidden" name="id" value="<?= (int) $msg['id'] ?>">
                    <button type="submit" class="btn btn-small btn-danger"><?= icon('trash', 16) ?> <?= e(t('admin.delete')) ?></button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>

<h3 id="members"><?= e(t('dash.members')) ?> (<?= count($members) ?>)</h3>
<div class="table-wrap">
<table class="book-table admin-table" border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr>
            <th>#</th>
            <th><?= e(t('form.username')) ?></th>
            <th><?= e(t('form.full_name')) ?></th>
            <th><?= e(t('form.email')) ?></th>
            <th><?= e(t('admin.role')) ?></th>
            <th><?= e(t('dash.member_since')) ?></th>
            <th><?= e(t('admin.actions')) ?></th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($members as $member): ?>
        <tr>
            <td valign="bottom"><?= (int) $member['id'] ?></td>
            <td valign="bottom"><b><?= e($member['username']) ?></b></td>
            <td valign="bottom"><i><?= e($member['full_name']) ?></i></td>
            <td valign="bottom"><?= e($member['email']) ?></td>
            <td valign="bottom"><span class="role role-<?= e($member['role']) ?>"><?= e(t('role.' . $member['role'])) ?></span></td>
            <td valign="bottom" nowrap><?= e(show_date($member['created_at'])) ?></td>
            <td valign="bottom">
                <?php if ($member['role'] === 'admin'): ?>
                    <span class="muted">—</span>
                <?php else: ?>
                    <form method="post" action="admin.php" onsubmit="return confirm('<?= $confirm ?>');">
                        <?= Csrf::field() ?>
                        <input type="hidden" name="action" value="delete_member">
                        <input type="hidden" name="id" value="<?= (int) $member['id'] ?>">
                        <button type="submit" class="btn btn-small btn-danger"><?= icon('trash', 16) ?> <?= e(t('admin.delete')) ?></button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
