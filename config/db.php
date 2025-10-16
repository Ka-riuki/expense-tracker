<?php
// config/db.php
// PDO connection settings. Update with your DB credentials.

$DB_HOST = 'localhost';
$DB_NAME = 'expense_track';
$DB_USER = 'root';
$DB_PASS = '';

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO("mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4", $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    // In production, log error and show generic message
    exit('Database connection failed: ' . $e->getMessage());
}
