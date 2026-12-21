<?php

declare(strict_types=1);

$task = ['title' => 'سكريبت', 'hours' => 3];

// print_r للمصفوفات
print_r($task);

// var_dump بالأنواع
var_dump($task['hours']);

// سطر واحد مقروء
echo json_encode($task, JSON_UNESCAPED_UNICODE), "\n";
