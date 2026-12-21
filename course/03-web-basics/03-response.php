<?php

declare(strict_types=1);

// الرد برضه نص: سطر حالة، هيدرز، سطر فاضي، وبعدين الجسم.
$body = json_encode(['ok' => true, 'tasks' => 3], JSON_UNESCAPED_UNICODE);

$response = "HTTP/1.1 200 OK\r\n"
    . "Content-Type: application/json; charset=utf-8\r\n"
    . "Content-Length: " . strlen($body) . "\r\n"
    . "Connection: close\r\n"
    . "\r\n"
    . $body;

echo str_replace("\r\n", "\\r\\n\n", $response), "\n";
echo "طول الجسم بالبايت: " . strlen($body) . "\n";
