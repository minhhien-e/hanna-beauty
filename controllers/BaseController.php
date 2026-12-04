<?php

require_once __DIR__ . '/../utils/ResponseWrapper.php';

class BaseController
{
    protected function render(string $view, array $data = [], string $layout = 'user'): void
    {
        extract($data, EXTR_SKIP);
        $content = __DIR__ . '/../views/' . $view . '.php';
        require __DIR__ . '/../views/index.php';
    }

    protected function json(?array $data, bool $success = true, ?string $error = null, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(
            ResponseWrapper::wrap($data, $success, $error),
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );
    }
}
