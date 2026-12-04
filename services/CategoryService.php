<?php

require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../repositories/CategoryRepository.php';
require_once __DIR__ . '/../utils/FileUtils.php';

class CategoryService
{
    private CategoryRepository $categoryRepository;

    public function __construct(CategoryRepository $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    public function getAllCategories(): array
    {
        return $this->categoryRepository->findAll();
    }

    public function getCategoryById(int $id): ?Category
    {
        return $this->categoryRepository->findById($id);
    }

    public function create(array $data, array $file): ?Category
    {
        $image = FileUtils::uploadFiles($file);
        $imagePath = $image[0] ?? '';

        return $this->categoryRepository->create(
            (string) ($data['name'] ?? ''),
            $imagePath,
            (string) ($data['description'] ?? '')
        );
    }

    public function delete(int $id): void
    {
        $this->categoryRepository->delete($id);
    }
}
