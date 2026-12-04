<?php

require_once __DIR__ . '/../repositories/ServiceRepository.php';
require_once __DIR__ . '/../repositories/CategoryRepository.php';
require_once __DIR__ . '/../controllers/ServiceController.php';

class ServiceRouter
{
    private PDO $conn;

    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }

    public function handle($method, $path)
    {
        if ($method === 'GET' && $path === '/index.php/service-detail') {
            $name = $_GET['name'] ?? '';
            $serviceRepo = new ServiceRepository($this->conn);
            $categoryRepo = new CategoryRepository($this->conn);

            $service = new ServiceService($serviceRepo);
            $categoryService = new CategoryService($categoryRepo);

            $controller = new ServiceController($service, $categoryService);
            $controller->index($name);
            exit;
        } elseif ($method === 'GET' && $path === '/index.php/services') {
            $serviceRepo = new ServiceRepository($this->conn);
            $service = new ServiceService($serviceRepo);

            $controller = new ServiceController($service);
            $controller->getServices();
            exit;
        } elseif ($method === 'DELETE' && $path === '/index.php/services') {
            $serviceRepo = new ServiceRepository($this->conn);
            $controller = new ServiceController(new ServiceService($serviceRepo));
            $id = (int) ($_GET['id'] ?? 0);

            $controller->deleteService($id);
            exit;
        }
    }
}
