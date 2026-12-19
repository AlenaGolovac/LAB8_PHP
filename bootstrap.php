<?php
declare(strict_types=1);

error_reporting(E_ALL);

ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');

// Обробка необроблених винятків
set_exception_handler(function (Throwable $e): void {

    // Детальна інформація записується до журналу
    error_log(
        get_class($e) . ': ' . $e->getMessage()
        . ' | Файл: ' . $e->getFile()
        . ' | Рядок: ' . $e->getLine()
    );

    http_response_code(500);

    if (
        basename($_SERVER['SCRIPT_NAME'] ?? '') === 'api.php'
    ) {
        header('Content-Type: application/json; charset=utf-8');

        echo json_encode([
            'success' => false,
            'error' => 'Внутрішня помилка сервера'
        ], JSON_UNESCAPED_UNICODE);

    } else {
        header('Content-Type: text/plain; charset=utf-8');
        echo 'Внутрішня помилка сервера';
    }
});