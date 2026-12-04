<?php

require_once __DIR__ . '/HomeRouter.php';
require_once __DIR__ . '/ServiceRouter.php';
require_once __DIR__ . '/AdminRouter.php';
require_once __DIR__ . '/CategoryRouter.php';
require_once __DIR__ . '/../utils/ResponseWrapper.php';

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$cleanPath = rtrim(preg_replace('#^/index\.php#', '', $path), '/') ?: '/';

$routers = [
    new HomeRouter($conn),
    new ServiceRouter($conn),
    new AdminRouter($conn),
    new CategoryRouter($conn),
];

foreach ($routers as $router) {
    $router->handle($method, $cleanPath);
}

http_response_code(404);

$accept = $_SERVER['HTTP_ACCEPT'] ?? '';
if ($method !== 'GET' || strpos($accept, 'application/json') !== false) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(
        ResponseWrapper::wrap(null, false, 'Route not found'),
        JSON_UNESCAPED_UNICODE
    );
    exit;
}

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>404 – Không tìm thấy trang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">
    <div class="text-center p-4">
        <h1 class="display-4 fw-bold text-success">404</h1>
        <p class="text-muted mb-4">Không tìm thấy trang bạn yêu cầu.</p>
        <a href="/" class="btn btn-success rounded-pill px-4">Quay về trang chủ</a>
    </div>
</body>
</html>
