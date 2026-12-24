<?php
class View
{
    private static $shared = [];

    public static function share(array $data): void
    {
        self::$shared = array_merge(self::$shared, $data);
    }

    public static function render(string $page, array $data = []): void
    {
        extract(self::$shared);
        extract($data);
        $pageFile = __DIR__ . '/../views/pages/' . $page . '.php';

        require __DIR__ . '/../views/layout.php';
    }

    public static function renderBare(string $page, array $data = []): void
    {
        extract(self::$shared);
        extract($data);

        require __DIR__ . '/../views/pages/' . $page . '.php';
    }
}
