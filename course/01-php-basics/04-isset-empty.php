<?php

declare(strict_types=1);

$task = ['title' => 'سكريبت', 'hours' => 0, 'done' => false];

// isset: المفتاح موجود وقيمته مش null
var_dump(isset($task['title']));   // true
var_dump(isset($task['due']));     // false

// empty: فاضي أو صفر أو نص فاضي أو null
var_dump(empty($task['hours']));   // true
var_dump(empty($task['title']));   // false

// الفرق بيبان في الأصفار
$count = 0;
var_dump(isset($count));           // true
var_dump(empty($count));           // true
