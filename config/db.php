<?php
require_once __DIR__ . '/env.php';

if (file_exists(__DIR__ . '/../.env')) {
    load_env(__DIR__ . '/../.env');
}

$host   = env('DB_HOST', 'localhost');
$dbname = env('DB_NAME', 'blog_app');
$dbUser = env('DB_USER', 'root');
$dbPass = env('DB_PASS', '');

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $dbUser, $dbPass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}