<?php

require_once __DIR__ . '/../repositories/CategoryRepository.php';
require_once __DIR__ . '/../repositories/ServiceRepository.php';
require_once __DIR__ . '/../controllers/Admin/DashboardController.php';
require_once __DIR__ . '/../controllers/Admin/CategoryController.php';
require_once __DIR__ . '/../controllers/Admin/ServiceController.php';

class AdminRouter
{
    private PDO $conn;

    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }

    public function handle(string $method, string $path): void
    {
        // Trang Dashboard Admin
        if ($method === 'GET' && $path === '/admin') {
            $categoryRepo = new CategoryRepository($this->conn);
            $serviceRepo = new ServiceRepository($this->conn);

            $controller = new AdminDashboardController(
                new CategoryService($categoryRepo),
                new ServiceService($serviceRepo)
            );
            $controller->index();
            exit;
        }

        // Admin Category APIs
        if ($method === 'GET' && $path === '/admin/categories') {
            $this->makeCategoryController()->getCategories();
            exit;
        }

        if ($method === 'POST' && ($path === '/admin/categories' || $path === '/admin/category')) {
            $this->makeCategoryController()->createCategory();
            exit;
        }

        if ($method === 'DELETE' && preg_match('#^/admin/categories/(\d+)$#', $path, $matches)) {
            $this->makeCategoryController()->deleteCategory((int) $matches[1]);
            exit;
        }

        // Admin Service APIs
        if ($method === 'GET' && $path === '/admin/services') {
            $this->makeServiceController()->getServices();
            exit;
        }

        if ($method === 'POST' && ($path === '/admin/services' || $path === '/admin/service')) {
            $this->makeServiceController()->createService();
            exit;
        }

        if ($method === 'DELETE' && preg_match('#^/admin/services/(\d+)$#', $path, $matches)) {
            $this->makeServiceController()->deleteService((int) $matches[1]);
            exit;
        }
    }

    private function makeCategoryController(): AdminCategoryController
    {
        $categoryRepo = new CategoryRepository($this->conn);
        return new AdminCategoryController(new CategoryService($categoryRepo));
    }

    private function makeServiceController(): AdminServiceController
    {
        $serviceRepo = new ServiceRepository($this->conn);
        return new AdminServiceController(new ServiceService($serviceRepo));
    }
}
