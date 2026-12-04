<?php

require_once __DIR__ . '/../services/CategoryService.php';

class BaseController
{
    protected ?CategoryService $categoryService;

    public function __construct(?CategoryService $categoryService = null)
    {
        $this->categoryService = $categoryService;
    }

    protected function render(string $view, array $data = []): void
    {
        if (!isset($data['categories']) && $this->categoryService !== null) {
            $categories = array_map(
                fn($c) => $c->toArray(),
                $this->categoryService->getAllCategories()
            );
        }

        extract($data);
        require __DIR__ . '/../views/' . $view . '.php';
    }
}
