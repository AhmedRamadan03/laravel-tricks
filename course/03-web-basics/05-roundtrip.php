<?php

declare(strict_types=1);

// رحلة كاملة: بنبعت ريكوست خام بإيدينا وبنطبع اللي رجع بالظبط.
// شغّل السيرفر الأول في تيرمنال تاني:  php -S 127.0.0.1:8123 -t public

$port = (int) ($argv[1] ?? 8123);

function request(int $port, string $path): string
{
    $socket = stream_socket_client("tcp://127.0.0.1:{$port}", $errno, $errstr, 2);
    if ($socket === false) {
        exit("مش قادر أوصل للسيرفر على البورت {$port}: {$errstr}\n");
    }

    fwrite($socket, "GET {$path} HTTP/1.1\r\nHost: 127.0.0.1\r\nConnection: close\r\n\r\n");
    $response = stream_get_contents($socket);
    fclose($socket);

    return $response;
}

foreach (['/tasks', '/old', '/nothing'] as $path) {
    echo "===== GET {$path}\n";
    [$head, $body] = array_pad(explode("\r\n\r\n", request($port, $path), 2), 2, '');
    echo $head, "\n\n";
    echo trim($body) !== '' ? substr(trim($body), 0, 200) . "\n\n" : "\n";
}
