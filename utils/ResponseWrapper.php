<?php

class ResponseWrapper
{
    public static function wrap(?array $data, bool $isSuccess, ?string $error = null): array
    {
        return [
            'success' => $isSuccess,
            'data' => $data,
            'error' => $error,
        ];
    }
}
