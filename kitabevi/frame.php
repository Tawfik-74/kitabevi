<?php
require __DIR__ . '/bootstrap.php';

$category = $_GET['c'] ?? '';

if (!in_array($category, $config['categories'], true)) {
    $category = $config['categories'][0];
}

View::renderBare('frame', [
    'category' => $category,
    'books'    => $bookRepo->byCategory($category),
]);
