<?php
require __DIR__ . '/bootstrap.php';

if (!$auth->check()) {
    redirect('login.php');
}

View::render('dashboard', [
    'pageTitle' => t('nav.dashboard'),
    'active'    => 'dashboard',
    'flash'     => Flash::get(),
    'profile'   => (new UserRepository($db))->findById($auth->userId()),
]);
