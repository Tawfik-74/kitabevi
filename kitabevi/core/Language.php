<?php
class Language
{
    private $supported;
    private $current;
    private $texts = [];
    private $langDir;

    public function __construct(string $langDir, array $supported, string $default)
    {
        $this->langDir   = $langDir;
        $this->supported = $supported;
        $this->current   = $default;
    }

    public function detect(): void
    {
        if (isset($_GET['lang']) && in_array($_GET['lang'], $this->supported, true)) {
            $_SESSION['lang'] = $_GET['lang'];
        }

        if (isset($_SESSION['lang']) && in_array($_SESSION['lang'], $this->supported, true)) {
            $this->current = $_SESSION['lang'];
        }

        $this->texts = require $this->langDir . '/' . $this->current . '.php';
    }

    public function current(): string
    {
        return $this->current;
    }

    public function supported(): array
    {
        return $this->supported;
    }

    public function get(string $key): string
    {
        return $this->texts[$key] ?? $key;
    }
}
