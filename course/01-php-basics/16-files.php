<?php

declare(strict_types=1);

// الفولدر لازم يكون موجود قبل الكتابة
$dir = __DIR__ . '/storage';
if (!is_dir($dir)) {
    mkdir($dir);
}

$path = $dir . '/tasks.json';

// كتابة وقراءة ملف
file_put_contents($path, json_encode(['count' => 3]));
echo file_get_contents($path), "\n";

// سطر ورا سطر
$csv = $dir . '/tasks.csv';
$handle = fopen($csv, 'w');
fputcsv($handle, ['title', 'hours']);
fputcsv($handle, ['سكريبت', 3]);
fclose($handle);

$handle = fopen($csv, 'r');
while (($row = fgetcsv($handle)) !== false) {
    echo implode(' / ', $row), "\n";
}
fclose($handle);

var_dump(is_file($path));
