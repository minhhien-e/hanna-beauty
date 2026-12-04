<?php

require_once __DIR__ . '/../repositories/ServiceRepository.php';
require_once __DIR__ . '/../repositories/CategoryRepository.php';
require_once __DIR__ . '/../controllers/User/ServiceController.php';

class ServiceRouter
{
    private PDO $conn;

    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }

    public function handle(string $method, string $path): void
    {
        if ($method !== 'GET') {
            return;
        }

        if ($path === '/service') {
            $categoryId = isset($_GET['id']) ? (int) $_GET['id'] : null;
            $this->makeController()->list($categoryId);
            exit;
        }

        if ($path === '/service-detail') {
            $name = $_GET['name'] ?? '';
            $this->makeController()->index($name);
            exit;
        }

        if ($path === '/services') {
            $this->makeController()->getServices();
            exit;
        }
    }

    private function makeController(): UserServiceController
    {
        $serviceRepo = new ServiceRepository($this->conn);
        $categoryRepo = new CategoryRepository($this->conn);

        return new UserServiceController(
            new ServiceService($serviceRepo),
            new CategoryService($categoryRepo)
        );
    }
}
