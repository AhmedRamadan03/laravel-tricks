<?php

declare(strict_types=1);

$tasks = [
    ['title' => 'سكريبت', 'hours' => 3, 'done' => true],
    ['title' => 'صوت', 'hours' => 1, 'done' => false],
    ['title' => 'رندر', 'hours' => 2, 'done' => false],
];

// اللي خلص بس
$done = array_filter($tasks, fn (array $task): bool => $task['done']);

// تقرير صغير من المصفوفة
$report = [
    'total' => count($tasks),
    'done' => count($done),
    'hours_done' => array_sum(array_column($done, 'hours')),
    'titles' => array_column($done, 'title'),
];

echo json_encode($report, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
