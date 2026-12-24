<?php
require __DIR__ . '/bootstrap.php';

$category = $_GET['c'] ?? '';

if (!in_array($category, $config['categories'], true)) {
    redirect('index.php');
}

View::render('category', [
    'pageTitle'  => t('cat.' . $category),
    'active'     => 'cat-' . $category,
    'transition' => true,
    'category'   => $category,
    'books'      => $bookRepo->byCategory($category),
]);
