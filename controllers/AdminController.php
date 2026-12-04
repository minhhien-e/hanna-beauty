<?php
require_once __DIR__ . '/../services/CategoryService.php';
require_once __DIR__ . '/../services/ServiceService.php';

class AdminController
{
    private CategoryService $categoryService;
    private ServiceService $service;
    public function __construct(CategoryService $categoryService, ServiceService $service)
    {
        $this->categoryService = $categoryService;
        $this->service = $service;
    }
    public function index()
    {
        $categories = $this->categoryService->getAllCategories();
        $services = $this->service->getAllServices();
        require __DIR__ . '/../views/admin/index.php';
    }
}