<?php

declare(strict_types=1);

$raw = <<<'HTTP'
GET /tasks HTTP/1.1
Host: example.com
User-Agent: Mozilla/5.0
Accept: text/html
Cookie: session=abc123; theme=dark

HTTP;

$lines = explode("\n", trim($raw));
array_shift($lines); // سطر الريكوست

$headers = [];
foreach ($lines as $line) {
    if (!str_contains($line, ':')) {
        continue;
    }
    [$name, $value] = explode(':', $line, 2);
    $headers[strtolower(trim($name))] = trim($value);
}

echo "host:  {$headers['host']}\n";
echo "accept: {$headers['accept']}\n";
echo "cookie: {$headers['cookie']}\n";

parse_str(str_replace('; ', '&', $headers['cookie']), $cookies);
echo "session: {$cookies['session']}\n";
