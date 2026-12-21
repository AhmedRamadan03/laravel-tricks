<?php

declare(strict_types=1);

$task = ['title' => 'سكريبت', 'hours' => 3];

// تفكيك بمفاتيح
['title' => $title, 'hours' => $hours] = $task;
echo $title, ' — ', $hours, "\n";

// تفكيك بالمكان
[$first, $second] = ['php', 'laravel'];
echo $first, ' ', $second, "\n";

// تبديل قيمتين من غير متغير مساعد
$a = 1;
$b = 2;
[$a, $b] = [$b, $a];
echo $a, $b, "\n";

// نفس الحكاية في foreach
foreach ([['a', 1], ['b', 2]] as [$name, $value]) {
    echo $name, '=', $value, "\n";
}
