<?php
require __DIR__ . '/bootstrap.php';

if ($auth->check()) {
    redirect('dashboard.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $validator = new Validator();
    $validator->required('username', $username, t('err.username_required'))
              ->required('password', $password, t('err.password_required'));

    if ($validator->passes() && !$auth->attempt($username, $password)) {
        $validator->addError('login', t('err.login_failed'));
    }

    if ($validator->passes()) {
        redirect($auth->isAdmin() ? 'admin.php' : 'dashboard.php');
    }

    $errors = $validator->errors();
}

View::render('login', [
    'pageTitle'  => t('nav.login'),
    'active'     => 'login',
    'errors'     => $errors,
    'registered' => isset($_GET['registered']),
]);
