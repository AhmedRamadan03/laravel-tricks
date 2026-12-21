<?php

declare(strict_types=1);

$counter = 0;

// الدالة مش شايفة اللي بره خالص
function incrementValue(int $value): int
{
    return $value + 1;
}

$counter = incrementValue($counter);
$counter = incrementValue($counter);

echo $counter, "\n";   // 2

// static بتحفظ القيمة بين النداءات
function nextId(): int
{
    static $id = 0;

    return ++$id;
}

echo nextId(), nextId(), nextId(), "\n";
