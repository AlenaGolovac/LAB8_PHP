<?php
declare(strict_types=1);

function csrfStart(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        if (!session_start([
            'use_strict_mode' => 1,
            'use_only_cookies' => 1,
            'cookie_httponly' => true,
            'cookie_samesite' => 'Lax',
            'cookie_secure' => !empty($_SERVER['HTTPS'])
                && $_SERVER['HTTPS'] !== 'off'
        ])) {
            throw new RuntimeException('Помилка сесії');
        }
    }
}

// Генерація токена
function csrfToken(): string {
    csrfStart();

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// Перевірка токена
function csrfValid(): bool {
    csrfStart();

    $expected = $_SESSION['csrf_token'] ?? null;

    $provided = $_SERVER['HTTP_X_CSRF_TOKEN']
        ?? $_POST['csrf_token']
        ?? null;

    return is_string($expected)
        && $expected !== ''
        && is_string($provided)
        && hash_equals($expected, $provided);
}

// Оновлення токена після зміни даних
function csrfRotate(): void {
    csrfStart();

    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}