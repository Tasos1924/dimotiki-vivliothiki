<?php
/** Σύνδεση των σελίδων λογαριασμού με τη MariaDB. */
class Database
{
    /** Ανοίγει σύνδεση PDO με UTF-8 και παραμετροποιημένα ερωτήματα στον server. */
    public static function connect(): PDO
    {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        return new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
