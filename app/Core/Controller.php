<?php

declare(strict_types=1);

class Controller
{
    protected function view(string $template, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = __DIR__ . '/../Views/' . ltrim($template, '/') . '.php';
        if (!file_exists($viewFile)) {
            throw new RuntimeException("View tidak ditemukan: {$viewFile}");
        }
        require $viewFile;
    }

    protected function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }

    protected function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
