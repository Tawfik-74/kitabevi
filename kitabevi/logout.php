<?php
require __DIR__ . '/bootstrap.php';

$auth->logout();
redirect('index.php');
