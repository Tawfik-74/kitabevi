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
$uploader  = new CoverUploader(__DIR__ . '/assets/images/books/uploads', 'assets/images/books/uploads');

$id      = (int) ($_GET['id'] ?? 0);
$editing = $id > 0;
$book    = $editing ? $bookAdmin->find($id) : null;

if ($editing && $book === null) {
    redirect('admin.php');
}

$form = $book ?? [
    'author' => '', 'category' => $config['categories'][0], 'price' => '', 'old_price' => '',
    'stock' => '0', 'publish_date' => date('Y-m-d'), 'cover' => '', 'author_link' => '',
    'publisher' => '', 'publisher_address' => '', 'publisher_phone' => '',
];
foreach ($config['languages'] as $lang) {
    $form += ['title_' . $lang => '', 'description_' . $lang => ''];
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['author', 'category', 'price', 'old_price', 'stock', 'publish_date', 'author_link',
              'publisher', 'publisher_address', 'publisher_phone'] as $field) {
        $form[$field] = trim($_POST[$field] ?? '');
    }
    foreach ($config['languages'] as $lang) {
        $form['title_' . $lang]       = trim($_POST['title_' . $lang] ?? '');
        $form['description_' . $lang] = trim($_POST['description_' . $lang] ?? '');
    }

    $validator = new Validator();
    if (!Csrf::check($_POST['csrf_token'] ?? null)) {
        $validator->addError('form', t('admin.bad_token'));
    }
    foreach ($config['languages'] as $lang) {
        $validator->required('title_' . $lang, $form['title_' . $lang], t('err.title_required'));
    }
    $validator->required('author', $form['author'], t('err.author_required'))
              ->inList('category', $form['category'], $config['categories'], t('err.category_required'))
              ->required('price', $form['price'], t('err.price_required'))
              ->number('price', $form['price'], 0, t('err.price_invalid'))
              ->number('old_price', $form['old_price'], 0, t('err.price_invalid'))
              ->required('stock', $form['stock'], t('err.stock_required'))
              ->number('stock', $form['stock'], 0, t('err.stock_invalid'))
              ->required('publish_date', $form['publish_date'], t('err.date_required'))
              ->date('publish_date', $form['publish_date'], t('err.date_invalid'))
              ->required('author_link', $form['author_link'], t('err.link_required'))
              ->url('author_link', $form['author_link'], t('err.link_invalid'))
              ->required('publisher', $form['publisher'], t('err.publisher_required'))
              ->required('publisher_address', $form['publisher_address'], t('err.address_required'))
              ->required('publisher_phone', $form['publisher_phone'], t('err.phone_required'));

    if ($form['stock'] !== '' && !ctype_digit($form['stock'])) {
        $validator->addError('stock', t('err.stock_invalid'));
    }
    if ($form['old_price'] !== '' && is_numeric($form['old_price']) && is_numeric($form['price'])
        && (float) $form['old_price'] <= (float) $form['price']) {
        $validator->addError('old_price', t('err.old_price_low'));
    }

    $file    = $_FILES['cover'] ?? null;
    $newFile = $uploader->hasFile($file);
    if (!$editing && !$newFile) {
        $validator->addError('cover', t('err.cover_required'));
    }

    $newCover = null;
    if ($validator->passes() && $newFile) {
        $newCover = $uploader->save($file);
        if ($newCover === null) {
            $validator->addError('cover', t($uploader->error()));
        }
    }

    if ($validator->passes()) {
        $data              = $form;
        $data['price']     = (float) $form['price'];
        $data['old_price'] = $form['old_price'] === '' ? null : (float) $form['old_price'];
        $data['stock']     = (int) $form['stock'];
        $data['cover']     = $newCover ?? $book['cover'];

        if ($editing) {
            $bookAdmin->update($id, $data);
            if ($newCover !== null) {
                $uploader->delete($book['cover']);
            }
            Flash::set('success', t('admin.book_updated'));
        } else {
            $bookAdmin->create($data);
            Flash::set('success', t('admin.book_created'));
        }
        redirect('admin.php#books');
    }

    $errors = $validator->errors();
}

View::render('admin-book', [
    'pageTitle' => $editing ? t('admin.edit_book') : t('admin.add_book'),
    'active'    => 'admin',
    'hideAside' => true,
    'editing'   => $editing,
    'id'        => $id,
    'form'      => $form,
    'cover'     => $book['cover'] ?? '',
    'errors'    => $errors,
    'langs'     => $config['languages'],
]);
