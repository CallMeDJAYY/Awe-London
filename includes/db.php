<?php
$host   = getenv('DB_HOST') ?: 'mysql-1b277b77-davidfranics791-03af.a.aivencloud.com';
$port   = getenv('DB_PORT') ?: '20263';
$db     = getenv('DB_NAME') ?: 'defaultdb';
$user   = getenv('DB_USER') ?: 'avnadmin';
$pass   = getenv('DB_PASS') ?: 'AVNS_1HbdTwdPGx7CD8glUn_';
$caPath = getenv('DB_SSL_CA') ?: '';

$dsn = "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

if ($caPath !== '' && file_exists($caPath)) {
    $options[PDO::MYSQL_ATTR_SSL_CA] = $caPath;
    if (defined('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT')) {
        $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
    }
}

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    die('Database connection failed.');
}