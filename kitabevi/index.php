<?php
require __DIR__ . '/bootstrap.php';

View::render('home', [
    'pageTitle' => t('nav.home'),
    'active'    => 'home',
    'books'     => $bookRepo->all(),
]);
