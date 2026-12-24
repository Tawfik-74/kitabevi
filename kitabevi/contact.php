<?php
require __DIR__ . '/bootstrap.php';

$subjects = ['order', 'suggestion', 'complaint', 'other'];
$methods  = ['email', 'phone'];
$errors   = [];
$sent     = isset($_GET['sent']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name'           => trim($_POST['name'] ?? ''),
        'email'          => trim($_POST['email'] ?? ''),
        'phone'          => trim($_POST['phone'] ?? ''),
        'subject'        => $_POST['subject'] ?? '',
        'contact_method' => $_POST['contact_method'] ?? '',
        'newsletter'     => isset($_POST['newsletter']) ? 1 : 0,
        'message'        => trim($_POST['message'] ?? ''),
    ];

    $validator = new Validator();
    $validator->required('name', $data['name'], t('err.name_required'))
              ->required('email', $data['email'], t('err.email_required'))
              ->email('email', $data['email'], t('err.email_invalid'))
              ->inList('subject', $data['subject'], $subjects, t('err.subject_required'))
              ->inList('contact_method', $data['contact_method'], $methods, t('err.method_required'))
              ->required('message', $data['message'], t('err.message_required'));

    if ($validator->passes()) {
        (new MessageRepository($db))->create($data);
        redirect('contact.php?sent=1');
    }

    $errors = $validator->errors();
}

View::render('contact', [
    'pageTitle' => t('nav.contact'),
    'active'    => 'contact',
    'subjects'  => $subjects,
    'methods'   => $methods,
    'errors'    => $errors,
    'sent'      => $sent,
]);
