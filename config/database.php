<?php
/**
 * File: database/config.php
 * Chuc nang: Cau hinh ket noi MySQL bang PDO.
 * Cach hoat dong: Sua cac hang so DB_* theo moi truong local, sau do include
 * file nay o cac trang can truy van database.
 * Noi dat file: project/database/config.php
 */

define('DB_HOST', env_value('DB_HOST', 'localhost'));
define('DB_NAME', env_value('DB_NAME', 'greennest_db'));
define('DB_USER', env_value('DB_USER', 'root'));
define('DB_PASS', env_value('DB_PASS', ''));
define('DB_CHARSET', env_value('DB_CHARSET', 'utf8mb4'));

function getDatabaseConnection()
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $exception) {
        // Trong moi truong demo, tra ve null de website van hien thi neu chua tao DB.
        $pdo = null;
    }

    return $pdo;
}
