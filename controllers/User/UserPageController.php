<?php

require_once __DIR__ . '/../BaseController.php';
require_once __DIR__ . '/../../services/CategoryService.php';

class UserPageController extends BaseController
{
    protected ?CategoryService $categoryService;

    public function __construct(?CategoryService $categoryService = null)
    {
        $this->categoryService = $categoryService;
    }

    protected function render(string $view, array $data = [], string $layout = 'user'): void
    {
        if (!isset($data['categories']) && $this->categoryService !== null) {
            $data['categories'] = array_map(
                fn($c) => $c->toArray(),
                $this->categoryService->getAllCategories()
            );
        }

        parent::render($view, $data, $layout);
    }
}
