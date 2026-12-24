<?php
require __DIR__ . '/bootstrap.php';

$allBooks = $bookRepo->all();
$id       = isset($_GET['id']) ? (int) $_GET['id'] : (int) $allBooks[0]['id'];
$book     = $bookRepo->find($id);

if ($book === null) {
    redirect('book.php');
}

View::render('book', [
    'pageTitle' => $book['title'],
    'active'    => 'book',
    'allBooks'  => $allBooks,
    'book'      => $book,
]);
