<?php

declare(strict_types=1);

$name = 'أحمد';
$channel = 'لارافيل بالمصري';

// لصق وتداخل
echo 'أهلاً ' . $name . ' في ' . $channel . "\n";
echo "أهلاً {$name} في {$channel}\n";

// sprintf للقوالب
echo sprintf('%s — %d حلقة', $channel, 20), "\n";

// تقسيم ولحم
$tags = 'php,laravel,queue';
$parts = explode(',', $tags);
echo implode(' | ', $parts), "\n";

// تنظيف وبحث
$raw = '   laravel 13   ';
echo trim($raw), "\n";
echo str_replace('laravel', 'Laravel', $raw), "\n";

// عدد الحروف بالعربي محتاج mb_
echo mb_strlen($name), "\n";
