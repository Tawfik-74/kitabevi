<?php
require __DIR__ . '/bootstrap.php';

if (!$auth->check()) {
    redirect('login.php');
}
if (!$auth->isAdmin()) {
    Flash::set('error', t('admin.no_access'));
    redirect('dashboard.php');
}

$bookAdmin = new BookAdminRepository($db, $config['languages']);
$users     = new UserRepository($db);
$messages  = new MessageRepository($db);
$uploader  = new CoverUploader(__DIR__ . '/assets/images/books/uploads', 'assets/images/books/uploads');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id     = (int) ($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    $anchor = '';

    if (!Csrf::check($_POST['csrf_token'] ?? null)) {
        Flash::set('error', t('admin.bad_token'));
    } elseif ($action === 'delete_book') {
        $book = $bookAdmin->find($id);
        if ($book) {
            $bookAdmin->delete($id);
            $uploader->delete($book['cover']);
            Flash::set('success', t('admin.book_deleted'));
        }
        $anchor = '#books';
    } elseif ($action === 'delete_message') {
        $messages->delete($id);
        Flash::set('success', t('admin.message_deleted'));
        $anchor = '#messages';
    } elseif ($action === 'delete_member') {
        $users->deleteMember($id)
            ? Flash::set('success', t('admin.member_deleted'))
            : Flash::set('error', t('admin.cannot_delete_admin'));
        $anchor = '#members';
    }

    redirect('admin.php' . $anchor);
}

View::render('admin', [
    'pageTitle' => t('nav.admin'),
    'active'    => 'admin',
    'hideAside' => true,
    'flash'     => Flash::get(),
    'stats'     => [
        'books'    => $bookAdmin->count(),
        'members'  => $users->count(),
        'messages' => $messages->count(),
    ],
    'books'     => $bookRepo->all(),
    'messages'  => $messages->all(),
    'members'   => $users->all(),
]);
