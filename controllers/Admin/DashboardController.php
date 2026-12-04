<?php

require_once __DIR__ . '/../BaseController.php';
require_once __DIR__ . '/../../services/CategoryService.php';
require_once __DIR__ . '/../../services/ServiceService.php';

class AdminDashboardController extends BaseController
{
    private CategoryService $categoryService;
    private ServiceService $serviceService;

    public function __construct(CategoryService $categoryService, ServiceService $serviceService)
    {
        $this->categoryService = $categoryService;
        $this->serviceService = $serviceService;
    }

    public function index(): void
    {
        $categories = array_map(
            fn($category) => $category->toArray(),
            $this->categoryService->getAllCategories()
        );
        $services = array_map(
            fn($service) => $service->toArray(),
            $this->serviceService->getAllServices()
        );

        $categoryMap = [];
        foreach ($categories as $cat) {
            $categoryMap[$cat['id']] = $cat['name'];
        }

        $this->render('admin/index', [
            'title' => 'Quản trị Danh mục & Dịch vụ – Hanna Hair & Nail',
            'categories' => $categories,
            'services' => $services,
            'categoryMap' => $categoryMap,
        ], 'admin');
    }
}
