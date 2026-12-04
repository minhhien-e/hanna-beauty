<?php

require_once __DIR__ . '/UserPageController.php';
require_once __DIR__ . '/../../services/ServiceService.php';

class UserServiceController extends UserPageController
{
    private ServiceService $serviceService;

    public function __construct(ServiceService $serviceService, ?CategoryService $categoryService = null)
    {
        parent::__construct($categoryService);
        $this->serviceService = $serviceService;
    }

    public function list(?int $categoryId = null): void
    {
        if ($categoryId !== null && $categoryId > 0) {
            $category = $this->categoryService?->getCategoryById($categoryId);
            if ($category === null) {
                $this->renderNotFound('Không tìm thấy danh mục dịch vụ bạn yêu cầu.');
                return;
            }

            $currentCategory = $category->toArray();
            $serviceEntities = $this->serviceService->getServicesByCategoryId($categoryId);
        } else {
            $currentCategory = [
                'id' => 0,
                'name' => 'Tất cả dịch vụ',
                'description' => 'Khám phá trọn bộ dịch vụ làm đẹp Hair, Nails & Spa tại Hanna Hair & Nail.',
            ];
            $serviceEntities = $this->serviceService->getAllServices();
        }

        $services = array_map(fn($service) => $service->toArray(), $serviceEntities);

        $this->render('service/services', [
            'title' => $currentCategory['name'] . ' – Hanna Hair & Nail',
            'metaDescription' => $currentCategory['description'] ?: 'Dịch vụ ' . $currentCategory['name'] . ' tại Hanna Hair & Nail.',
            'activeNav' => 'services',
            'bodyClass' => 'page-services',
            'currentCategory' => $currentCategory,
            'services' => $services,
        ], 'user');
    }

    public function index(string $name): void
    {
        $service = $this->serviceService->getService($name);
        if ($service === null) {
            $this->renderNotFound('Không tìm thấy dịch vụ bạn yêu cầu.');
            return;
        }

        $category = $this->categoryService?->getCategoryById($service->getCategoryId());
        $categoryName = $category !== null ? $category->getName() : 'Dịch vụ';

        $relatedServices = $this->serviceService->getRelatedServices($name);
        $result = $service->toArray();
        $result['relatedServices'] = array_map(
            fn($relatedService) => $relatedService->toArray(),
            $relatedServices
        );

        $this->render('service/service_detail', [
            'title' => $result['name'] . ' – Hanna Hair & Nail',
            'metaDescription' => $result['description'],
            'activeNav' => 'services',
            'bodyClass' => 'page-service-detail',
            'categoryName' => $categoryName,
            'result' => $result,
        ], 'user');
    }

    public function getServices(): void
    {
        $services = $this->serviceService->getAllServices();
        $result = array_map(fn($service) => $service->toArray(), $services);

        $this->json($result, true);
    }

    private function renderNotFound(string $message): void
    {
        http_response_code(404);
        $this->render('errors/404', [
            'title' => '404 – Không tìm thấy trang – Hanna Hair & Nail',
            'activeNav' => '',
            'bodyClass' => 'page-404',
            'errorMessage' => $message,
        ], 'user');
    }
}
