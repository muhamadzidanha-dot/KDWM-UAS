<?php

/**
 * Core Database
 *
 * Wrapper singleton di atas PDO.
 * Semua query menggunakan prepared statement → aman dari SQL Injection.
 * Kompatibel: PHP 7.3+
 */
class Database
{
    /** @var PDO|null */
    private static $instance = null;

    private function __construct() {}

    /**
     * Kembalikan koneksi PDO tunggal (singleton).
     * @return PDO
     */
    public static function getInstance()
    {
        if (self::$instance === null) {
            $dsn = 'mysql:host=' . DB_HOST
                 . ';dbname='   . DB_NAME
                 . ';charset='  . DB_CHARSET;

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                die('<div style="font-family:monospace;padding:20px;color:red">
                    <strong>Database Connection Error:</strong><br>' .
                    htmlspecialchars($e->getMessage()) .
                    '</div>');
            }
        }

        return self::$instance;
    }
}
