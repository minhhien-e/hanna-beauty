<?php

require_once __DIR__ . '/UserPageController.php';
require_once __DIR__ . '/../../services/CategoryService.php';
require_once __DIR__ . '/../../services/ServiceService.php';

class HomeController extends UserPageController
{
    private ServiceService $serviceService;

    public function __construct(CategoryService $categoryService, ServiceService $serviceService)
    {
        parent::__construct($categoryService);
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

        $servicesByCategory = [];
        foreach ($services as $service) {
            $catId = (int) ($service['category_id'] ?? 0);
            $servicesByCategory[$catId][] = $service;
        }

        $featuredServices = array_slice($services, 0, 8);

        $this->render('home/index', [
            'title' => 'Hanna Hair & Nail – Nghệ thuật làm đẹp Hair, Nails & Spa',
            'metaDescription' => 'Hanna Hair & Nail – Điểm đến làm đẹp chuyên nghiệp với dịch vụ chăm sóc móng, sơn gel, nail nghệ thuật, cắt uốn nhuộm tóc và gội đầu dưỡng sinh.',
            'activeNav' => 'home',
            'bodyClass' => '',
            'categories' => $categories,
            'featuredServices' => $featuredServices,
            'servicesByCategory' => $servicesByCategory,
        ], 'user');
    }

    public function introduce(): void
    {
        $this->render('introduce', [
            'title' => 'Giới thiệu – Hanna Hair & Nail',
            'metaDescription' => 'Tìm hiểu về Hanna Hair & Nail – tầm nhìn, sứ mệnh, giá trị cốt lõi, các cột mốc phát triển và đội ngũ chuyên viên làm đẹp tận tâm.',
            'activeNav' => 'introduce',
            'bodyClass' => 'page-introduce',
        ], 'user');
    }
}
