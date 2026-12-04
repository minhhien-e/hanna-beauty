<?php

require_once __DIR__ . '/../BaseController.php';
require_once __DIR__ . '/../../services/ServiceService.php';

class AdminServiceController extends BaseController
{
    private ServiceService $serviceService;

    public function __construct(ServiceService $serviceService)
    {
        $this->serviceService = $serviceService;
    }

    public function getServices(): void
    {
        $services = $this->serviceService->getAllServices();
        $result = array_map(fn($service) => $service->toArray(), $services);

        $this->json($result, true);
    }

    public function createService(): void
    {
        $mainImage = $_FILES['main_image'] ?? ['error' => UPLOAD_ERR_NO_FILE];
        $gallery = $_FILES['images'] ?? null;

        try {
            $service = $this->serviceService->create($_POST, $mainImage, $gallery);
            if ($service === null) {
                $this->json(null, false, 'Không thể tạo dịch vụ mới', 500);
                return;
            }

            $this->json($service->toArray(), true, null, 201);
        } catch (InvalidArgumentException | LengthException $e) {
            $this->json(null, false, $e->getMessage(), 400);
        } catch (Throwable $e) {
            $this->json(null, false, 'Lỗi hệ thống khi tạo dịch vụ (kiểm tra lại danh mục đã chọn)', 500);
        }
    }

    public function deleteService(int $id): void
    {
        try {
            $deleted = $this->serviceService->deleteService($id);
            if (!$deleted) {
                $this->json(null, false, 'Không tìm thấy dịch vụ cần xóa', 404);
                return;
            }

            $this->json([
                'id' => $id,
                'message' => 'Xóa dịch vụ thành công',
            ], true);
        } catch (Throwable $e) {
            $this->json(null, false, 'Lỗi hệ thống khi xóa dịch vụ', 500);
        }
    }
}
