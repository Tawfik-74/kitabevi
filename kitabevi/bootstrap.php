<?php

session_start();

$config = require __DIR__ . '/config/config.php';

require __DIR__ . '/core/Database.php';
require __DIR__ . '/core/Language.php';
require __DIR__ . '/core/Auth.php';
require __DIR__ . '/core/Validator.php';
require __DIR__ . '/core/View.php';
require __DIR__ . '/core/Icon.php';
require __DIR__ . '/core/Csrf.php';
require __DIR__ . '/core/Flash.php';
require __DIR__ . '/core/CoverUploader.php';
require __DIR__ . '/core/helpers.php';
require __DIR__ . '/repositories/BookRepository.php';
require __DIR__ . '/repositories/UserRepository.php';
require __DIR__ . '/repositories/MessageRepository.php';
require __DIR__ . '/repositories/BookAdminRepository.php';

$db = Database::connect($config['db']);

$language = new Language(__DIR__ . '/lang', $config['languages'], $config['default_language']);
$language->detect();

$auth     = new Auth(new UserRepository($db));
$bookRepo = new BookRepository($db, $language->current());

View::share([
    'auth'           => $auth,
    'language'       => $language,
    'categories'     => $config['categories'],
    'categoryCounts' => $bookRepo->countByCategory(),
    'adBooks'        => $bookRepo->discounted(2),
]);
