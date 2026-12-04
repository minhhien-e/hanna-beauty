<?php

require_once __DIR__ . '/../repositories/CategoryRepository.php';
require_once __DIR__ . '/../repositories/ServiceRepository.php';
require_once __DIR__ . '/../controllers/AdminController.php';

class AdminRouter
{
    private PDO $conn;

    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }

    public function handle(string $method, string $path): void
    {
        if ($method === 'GET' && ($path === '/index.php/admin' || $path === '/index.php/admin/')) {
            $categoryRepo = new CategoryRepository($this->conn);
            $serviceRepo = new ServiceRepository($this->conn);

            $controller = new AdminController(
                new CategoryService($categoryRepo),
                new ServiceService($serviceRepo)
            );
            $controller->index();
            exit;
        } elseif (
            $method === 'DELETE' &&
            preg_match('#^/index\.php/services/(\d+)$#', $path, $matches)
        ) {
            $id = (int) $matches[1];
            $serviceRepo = new ServiceRepository($this->conn);
            $controller = new ServiceController(new ServiceService($serviceRepo));
            $controller->deleteService($id);
            exit;
        } elseif ($method === 'POST' && $path === '/index.php/admin/category') {
            $categoryRepo = new CategoryRepository($this->conn);
            $controller = new CategoryController(new CategoryService($categoryRepo));
            $controller->createCategory();
            exit;
        }
    }
}
