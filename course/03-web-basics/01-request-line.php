<?php

declare(strict_types=1);

// الريكوست اللي المتصفح بيبعته مش سحر: نص عادي.
$raw = <<<'HTTP'
GET /tasks?done=1&sort=title HTTP/1.1
Host: example.com
Accept: application/json

HTTP;

$lines = explode("\n", trim($raw));
[$method, $target, $version] = explode(' ', trim($lines[0]));

$parts = parse_url($target);
parse_str($parts['query'] ?? '', $query);

echo "method:  {$method}\n";
echo "path:    {$parts['path']}\n";
echo "version: {$version}\n";
echo "query:   " . json_encode($query, JSON_UNESCAPED_UNICODE) . "\n";
