<?php
declare(strict_types=1);

namespace App\Core;

final class Support
{
    public static function e(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrf(): void
    {
        $provided = $_POST['csrf_token'] ?? '';
        $stored = $_SESSION['csrf_token'] ?? '';
        if (!is_string($provided) || !is_string($stored) || $stored === '' || !hash_equals($stored, $provided)) {
            http_response_code(419);
            exit('A sessão do formulário expirou. Volte e tente novamente.');
        }
    }

    public static function redirect(string $route): never
    {
        header('Location: /?r=' . rawurlencode($route), true, 303);
        exit;
    }

    public static function flash(string $key, string $message): void
    {
        $_SESSION['flash'][$key] = $message;
    }

    public static function takeFlash(string $key): ?string
    {
        $message = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return is_string($message) ? $message : null;
    }
}
