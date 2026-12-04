<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../services/ServiceService.php';
require_once __DIR__ . '/../utils/ResponseWrapper.php';

class ServiceController extends BaseController
{
    private ServiceService $serviceService;

    public function __construct(ServiceService $serviceService, ?CategoryService $categoryService = null)
    {
        parent::__construct($categoryService);
        $this->serviceService = $serviceService;
    }
    public function index(string $name)
    {
        $service = $this->serviceService->getService($name);
        $relatedServices = $this->serviceService->getRelatedServices($name);
        $result = $service->toArray();
        $result['relatedServices'] = array_map(fn($relatedService) => $relatedService->toArray(), $relatedServices);

        $this->render('service/service_detail', ['result' => $result]);
    }

    public function getServices()
    {
        $services = $this->serviceService->getAllServices();
        $result = array_map(
            fn($service) => $service->toArray(),
            $services
        );
        header('Content-Type: application/json');

        echo json_encode(ResponseWrapper::wrap($result, true), JSON_UNESCAPED_UNICODE);
    }
    public function getService(string $name)
    {
        $service = $this->serviceService->getService($name);
        $relatedServices = $this->serviceService->getRelatedServices($name);
        $result = $service->toArray();
        $result['relatedServices'] = array_map(fn($relatedService) => $relatedService->toArray(), $relatedServices);


        header('Content-Type: application/json');

        echo json_encode(ResponseWrapper::wrap($result, true), JSON_UNESCAPED_UNICODE);

    }

    public function deleteService(int $id)
    {
        $this->serviceService->deleteService($id);

        header('Content-Type: application/json');
        echo json_encode(ResponseWrapper::wrap([
            'id' => $id,
            'message' => 'Xóa dịch vụ thành công',
        ], true), JSON_UNESCAPED_UNICODE);
    }
}
