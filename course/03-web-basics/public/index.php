<?php

declare(strict_types=1);

// تطبيق صغير جدًا: تلات مسارات وبس. ده اللي السيرفر بيرده.
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

if ($path === '/tasks') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'method' => $method,
        'tasks' => [
            ['id' => 1, 'title' => 'اكتب الحلقة'],
            ['id' => 2, 'title' => 'راجع الكود'],
        ],
    ], JSON_UNESCAPED_UNICODE);

    return;
}

if ($path === '/old') {
    header('Location: /tasks', true, 302);

    return;
}

http_response_code(404);
header('Content-Type: text/plain; charset=utf-8');
echo "مفيش حاجة على المسار ده\n";
