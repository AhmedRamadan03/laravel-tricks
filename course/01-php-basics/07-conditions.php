<?php

declare(strict_types=1);

$status = 'todo';

if ($status === 'done') {
    echo "خلصت\n";
} elseif ($status === 'doing') {
    echo "شغال عليه\n";
} else {
    echo "لسه ما بدأتش\n";
}

// match أنضف من سلسلة if
$label = match ($status) {
    'todo' => 'للتنفيذ',
    'doing' => 'جاري',
    'done' => 'تم',
    default => 'مش معروف',
};

echo $label, "\n";

// ?? للقيمة الافتراضية لو null
$name = $task['name'] ?? 'من غير اسم';

// ??= تسند لو فاضية
$count = null;
$count ??= 0;

echo $name, " / ", $count, "\n";
