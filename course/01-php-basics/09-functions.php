<?php

declare(strict_types=1);

// أنواع على المدخلات والمخرج
function hoursFor(string $title, int $episodes = 1): int
{
    return strlen($title) > 10 ? $episodes * 2 : $episodes;
}

// named arguments: بتسمي الباراميتر
echo hoursFor(title: 'أساسيات PHP', episodes: 3), "\n";

// variadic: أي عدد من القيم
function total(int ...$numbers): int
{
    return array_sum($numbers);
}

echo total(1, 2, 3, 4), "\n";

// نوع union
function label(int|string $value): string
{
    return is_int($value) ? "رقم {$value}" : "نص {$value}";
}

echo label(7), ' / ', label('سبعة'), "\n";
