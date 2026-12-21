<?php

declare(strict_types=1);

$rate = 2;

// closure بتاخد المتغير من بره بـ use
$cost = function (int $hours) use ($rate): int {
    return $hours * $rate;
};

// arrow function: بترث المتغيرات لوحدها
$double = fn (int $hours): int => $hours * $rate;

echo $cost(3), "\n";
echo $double(3), "\n";

// الكلوزرز بتتبعت للدوال
$tasks = [
    ['title' => 'سكريبت', 'hours' => 3],
    ['title' => 'صوت', 'hours' => 1],
];

$long = array_filter($tasks, fn ($task) => $task['hours'] > 2);
print_r(array_column($long, 'title'));
