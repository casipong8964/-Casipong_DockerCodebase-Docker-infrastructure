<?php
/**
 * db_config.php — Main System database connection
 * Connects to hotel_db on the shared MySQL container.
 */

$db_host = 'mysql';       // service name in docker-compose.yml
$db_name = 'hotel_db';
$db_user = 'appuser';
$db_pass = 'apppassword';

try {
    $pdo = new PDO(
        "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4",
        $db_user,
        $db_pass
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}
