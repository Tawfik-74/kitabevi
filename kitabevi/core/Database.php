<?php
class Database
{
    private static $connection = null;

    public static function connect(array $settings): mysqli
    {
        if (self::$connection === null) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

            try {
                self::$connection = new mysqli(
                    $settings['host'], $settings['user'], $settings['password'], $settings['name']
                );
            } catch (mysqli_sql_exception $e) {
                self::$connection = new mysqli(
                    $settings['host'], $settings['fallback_user'], $settings['fallback_password'], $settings['name']
                );
            }
            self::$connection->set_charset($settings['charset']);
        }

        return self::$connection;
    }
}
