<?php
class Validator
{
    private $errors = [];

    public function required(string $field, string $value, string $message): self
    {
        if (trim($value) === '') {
            $this->errors[$field] = $message;
        }
        return $this;
    }

    public function email(string $field, string $value, string $message): self
    {
        if ($value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = $message;
        }
        return $this;
    }

    public function minLength(string $field, string $value, int $min, string $message): self
    {
        if ($value !== '' && mb_strlen($value) < $min) {
            $this->errors[$field] = $message;
        }
        return $this;
    }

    public function same(string $field, string $value, string $other, string $message): self
    {
        if ($value !== $other) {
            $this->errors[$field] = $message;
        }
        return $this;
    }

    public function inList(string $field, string $value, array $allowed, string $message): self
    {
        if (!in_array($value, $allowed, true)) {
            $this->errors[$field] = $message;
        }
        return $this;
    }

    public function number(string $field, string $value, float $min, string $message): self
    {
        if ($value !== '' && (!is_numeric($value) || (float) $value < $min)) {
            $this->errors[$field] = $message;
        }
        return $this;
    }

    public function date(string $field, string $value, string $message): self
    {
        $date = DateTime::createFromFormat('Y-m-d', $value);
        if ($value !== '' && (!$date || $date->format('Y-m-d') !== $value)) {
            $this->errors[$field] = $message;
        }
        return $this;
    }

    public function url(string $field, string $value, string $message): self
    {
        if ($value !== '' && (!filter_var($value, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $value))) {
            $this->errors[$field] = $message;
        }
        return $this;
    }

    public function addError(string $field, string $message): self
    {
        $this->errors[$field] = $message;
        return $this;
    }

    public function passes(): bool
    {
        return empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
