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
        $name = trim((string) ($data['name'] ?? ''));
        if ($name === '') {
            throw new InvalidArgumentException('Vui lòng nhập tên danh mục');
        }

        $image = FileUtils::uploadFiles($file);
        $imagePath = $image[0] ?? '';
        if ($imagePath === '') {
            throw new InvalidArgumentException('Vui lòng chọn ảnh đại diện cho danh mục');
        }

        return $this->categoryRepository->create(
            $name,
            $imagePath,
            trim((string) ($data['description'] ?? ''))
        );
    }

    public function delete(int $id): bool
    {
        return $this->categoryRepository->delete($id);
    }
}
