<?php

require_once __DIR__ . '/../repositories/CategoryRepository.php';
require_once __DIR__ . '/../controllers/Admin/CategoryController.php';

class CategoryRouter
{
    private PDO $conn;

    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }

    public function handle(string $method, string $path): void
    {
        if ($method === 'GET' && $path === '/categories') {
            $categoryRepo = new CategoryRepository($this->conn);
            $controller = new AdminCategoryController(new CategoryService($categoryRepo));
            $controller->getCategories();
            exit;
        }
    }
}
