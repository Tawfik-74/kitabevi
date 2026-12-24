<?php

require __DIR__ . '/bootstrap.php';

if ($auth->check()) {
    redirect('dashboard.php');
}

$users  = new UserRepository($db);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $fullName = trim($_POST['full_name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['password_confirm'] ?? '';

    $validator = new Validator();
    $validator->required('username', $username, t('err.username_required'))
              ->minLength('username', $username, 3, t('err.username_short'))
              ->required('full_name', $fullName, t('err.name_required'))
              ->required('email', $email, t('err.email_required'))
              ->email('email', $email, t('err.email_invalid'))
              ->required('password', $password, t('err.password_required'))
              ->minLength('password', $password, 4, t('err.password_short'))
              ->same('password_confirm', $confirm, $password, t('err.password_match'));

    if ($username !== '' && $users->usernameExists($username)) {
        $validator->addError('username', t('err.username_taken'));
    }

    if ($validator->passes()) {
        $users->create($username, $password, $fullName, $email);
        redirect('login.php?registered=1');
    }

    $errors = $validator->errors();
}

View::render('register', [
    'pageTitle' => t('nav.register'),
    'active'    => 'register',
    'errors'    => $errors,
]);
