<?php

require_once __DIR__ . '/../repositories/CategoryRepository.php';
require_once __DIR__ . '/../controllers/CategoryController.php';

class CategoryRouter
{
    private PDO $conn;

    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }

    public function handle($method, $path)
    {
        if ($method === 'GET' && $path === '/index.php/categories') {
            $categoryRepo = new CategoryRepository($this->conn);
            $service = new CategoryService($categoryRepo);

            $controller = new CategoryController($service);
            $controller->getCategories();
            exit;
        } elseif ($method === 'DELETE' && preg_match('#^/index\.php/categories/(\d+)$#', $path, $matches)) {
            $id = (int) $matches[1];
            $categoryRepo = new CategoryRepository($this->conn);
            $service = new CategoryService($categoryRepo);

            $controller = new CategoryController($service);
            $controller->deleteCategory($id);
            exit;
        }
    }
}
