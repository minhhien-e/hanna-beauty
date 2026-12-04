<?php

require_once __DIR__ . '/../repositories/CategoryRepository.php';
require_once __DIR__ . '/../repositories/ServiceRepository.php';
require_once __DIR__ . '/../controllers/User/HomeController.php';

class HomeRouter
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

        if ($path === '/' || $path === '/home') {
            $this->makeController()->index();
            exit;
        }

        if ($path === '/introduce') {
            $this->makeController()->introduce();
            exit;
        }
    }

    private function makeController(): HomeController
    {
        $categoryRepo = new CategoryRepository($this->conn);
        $serviceRepo = new ServiceRepository($this->conn);

        return new HomeController(
            new CategoryService($categoryRepo),
            new ServiceService($serviceRepo)
        );
    }
}
