<?php

declare(strict_types=1);

$total = 1499.5;

echo round($total), "\n";             // 1500
echo round($total, 1), "\n";          // 1499.5
echo number_format($total, 2), "\n";  // 1,499.50

// قسمة صحيحة والباقي
echo intdiv(17, 5), "\n";             // 3
echo 17 % 5, "\n";                    // 2

// التحويل الصريح
var_dump((int) '42');
var_dump((bool) '0');
var_dump((float) '3.5');
