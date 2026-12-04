<?php

require_once __DIR__ . '/../services/CategoryService.php';
require_once __DIR__ . '/../utils/ResponseWrapper.php';

class CategoryController
{
    private CategoryService $categoryService;
    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }
    public function getCategories()
    {
        $categories = $this->categoryService->getAllCategories();
        $result = array_map(
            fn($category) => $category->toArray(),
            $categories
        );
        header('Content-Type: application/json');

        echo json_encode(ResponseWrapper::wrap($result, true), JSON_UNESCAPED_UNICODE);
    }
    public function createCategory()
    {
        $file = $_FILES['image'] ?? ['error' => UPLOAD_ERR_NO_FILE];
        $success = true;
        $data = null;
        $error = null;
        try {
            $category = $this->categoryService->create($_POST, $file);
            $data = $category->toArray();
        } catch (Exception $e) {
            $error = $e->getMessage();
            $success = false;
        }
        header('Content-Type: application/json');
        echo json_encode(ResponseWrapper::wrap($data, $success, $error), JSON_UNESCAPED_UNICODE);
    }

    public function deleteCategory(int $id)
    {
        $this->categoryService->delete($id);
        header('Content-Type: application/json');
        echo json_encode(ResponseWrapper::wrap(['id' => $id], true), JSON_UNESCAPED_UNICODE);
    }


}