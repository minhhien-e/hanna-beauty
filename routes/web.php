<?php

require_once __DIR__ . '/CategoryRouter.php';
require_once __DIR__ . '/ServiceRouter.php';
require_once __DIR__ . '/AdminRouter.php';

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($method === 'GET' && ($path === '/' || $path === '/index.php')) {
    require __DIR__ . '/../views/home/index.php';
    exit;
}

$categoryRouter = new CategoryRouter($conn);
$categoryRouter->handle($method, $path);

$serviceRouter = new ServiceRouter($conn);
$serviceRouter->handle($method, $path);

$adminRouter = new AdminRouter($conn);
$adminRouter->handle($method, $path);

http_response_code(404);

header('Content-Type: application/json');

echo json_encode([
    'message' => 'API not found',
]);
