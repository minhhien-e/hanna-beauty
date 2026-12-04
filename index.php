<?php

if (PHP_SAPI === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if ($path !== '/' && $path !== '/index.php' && is_file(__DIR__ . $path)) {
        return false;
    }
}

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/database.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$database = new Database();
$conn = $database->connect();
if (!isset($conn)) {
    die('Database connection failed');
}

require_once __DIR__ . '/routes/web.php';
