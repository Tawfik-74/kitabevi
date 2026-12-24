<?php

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function t(string $key): string
{
    global $language;
    return $language->get($key);
}

function spaces(int $count): string
{
    return str_repeat('&nbsp;', $count);
}

function money($amount): string
{
    global $config;
    return number_format((float) $amount, 2, ',', '.') . ' ' . $config['currency'];
}

function show_date(string $date): string
{
    global $language;
    $time = strtotime($date);
    return $language->current() === 'tr' ? date('d.m.Y', $time) : date('M j, Y', $time);
}

function lang_url(string $code): string
{
    $query = $_GET;
    $query['lang'] = $code;
    return basename($_SERVER['PHP_SELF']) . '?' . http_build_query($query);
}

function old(string $key, string $default = ''): string
{
    return e($_POST[$key] ?? $default);
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function active(string $item, string $current): string
{
    return $item === $current ? 'active" aria-current="page' : '';
}

function icon(string $name, int $size = 18): string
{
    return Icon::svg($name, $size);
}

function field_error(array $errors, string $field): string
{
    if (!isset($errors[$field])) {
        return '';
    }
    return '<span class="field-error" id="err-' . e($field) . '">' . e($errors[$field]) . '</span>';
}

function invalid(array $errors, string $field): string
{
    return isset($errors[$field]) ? ' aria-invalid="true" aria-describedby="err-' . e($field) . '"' : '';
}
