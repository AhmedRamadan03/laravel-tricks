<?php

declare(strict_types=1);

$tasks = [
    ['title' => 'سكريبت', 'hours' => 3, 'done' => true],
    ['title' => 'صوت', 'hours' => 1, 'done' => true],
    ['title' => 'رندر', 'hours' => 2, 'done' => false],
];

// عناوين بس
$titles = array_column($tasks, 'title');

// اللي خلص بس
$done = array_filter($tasks, fn ($task) => $task['done']);

// مجموع الساعات
$hours = array_sum(array_column($tasks, 'hours'));

// تحويل كل عنصر
$labels = array_map(fn ($task) => $task['title'], $tasks);

print_r($titles);
echo "خلص: ", count($done), "\n";
echo "الساعات: {$hours}\n";
echo in_array('رندر', $titles, true) ? "فيه رندر\n" : "مفيش\n";
