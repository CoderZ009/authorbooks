<?php
define('BASE', '');
define('GA_ID', 'G-NVE226KHWT');
define('DB_HOST', 'sql101.infinityfree.com');
define('DB_NAME', 'if0_42193982_ebooks');
define('DB_USER', 'if0_42193982');
define('DB_PASS', 'fmAHlf5RV2');
define('DB_CHARSET', 'utf8mb4');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET,
        DB_USER, DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

} catch (PDOException $e) {
    die(json_encode(['error' => 'Database connection failed.']));
}
