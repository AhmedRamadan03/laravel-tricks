<?php

declare(strict_types=1);

$task = [
    'id' => 7,
    'title' => 'اكتب السكريبت',
    'tags' => ['php', 'laravel'],
    'done' => false,
];

// مصفوفة -> نص JSON
$json = json_encode($task, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
echo $json, "\n";

// نص JSON -> مصفوفة
$back = json_decode($json, true);
echo $back['title'], "\n";

// لو النص بايظ
$bad = json_decode('{oops', true);
var_dump(json_last_error() !== JSON_ERROR_NONE);
