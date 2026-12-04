<?php

require_once __DIR__ . '/../BaseController.php';
require_once __DIR__ . '/../../services/CategoryService.php';

class AdminCategoryController extends BaseController
{
    private CategoryService $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function getCategories(): void
    {
        $categories = $this->categoryService->getAllCategories();
        $result = array_map(fn($category) => $category->toArray(), $categories);

        $this->json($result, true);
    }

    public function createCategory(): void
    {
        $file = $_FILES['image'] ?? ['error' => UPLOAD_ERR_NO_FILE];

        try {
            $category = $this->categoryService->create($_POST, $file);
            if ($category === null) {
                $this->json(null, false, 'Không thể tạo danh mục mới', 500);
                return;
            }

            $this->json($category->toArray(), true, null, 201);
        } catch (InvalidArgumentException | LengthException $e) {
            $this->json(null, false, $e->getMessage(), 400);
        } catch (Throwable $e) {
            $this->json(null, false, 'Lỗi hệ thống khi tạo danh mục', 500);
        }
    }

    public function deleteCategory(int $id): void
    {
        try {
            $deleted = $this->categoryService->delete($id);
            if (!$deleted) {
                $this->json(null, false, 'Không tìm thấy danh mục cần xóa', 404);
                return;
            }

            $this->json([
                'id' => $id,
                'message' => 'Xóa danh mục thành công',
            ], true);
        } catch (Throwable $e) {
            $this->json(null, false, 'Không thể xóa danh mục (có thể đang chứa dịch vụ)', 409);
        }
    }
}
