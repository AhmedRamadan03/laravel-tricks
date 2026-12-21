<?php

declare(strict_types=1);

$tasks = ['سكريبت' => true, 'صوت' => true, 'رندر' => false];

// foreach على المفاتيح والقيم
foreach ($tasks as $title => $done) {
    echo $title, ' => ', $done ? 'تم' : 'لسه', "\n";
}

// for بعدد معروف
for ($i = 1; $i <= 3; $i++) {
    echo "حلقة {$i}\n";
}

// while بشرط
$left = 2;
while ($left > 0) {
    echo "باقي {$left}\n";
    $left--;
}

// continue و break
foreach ($tasks as $title => $done) {
    if ($done) {
        continue;
    }
    echo "فاضل: {$title}\n";
    break;
}
