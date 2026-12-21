<?php

declare(strict_types=1);

// التاريخ والوقت
$now = new DateTimeImmutable('now', new DateTimeZone('Africa/Cairo'));
echo $now->format('Y-m-d H:i'), "\n";

// إضافة مدة
$due = $now->modify('+3 days');
echo $due->format('Y-m-d'), "\n";

// الفرق بين تاريخين
$created = new DateTimeImmutable('2026-12-01 09:00');
$diff = $created->diff($now);
echo $diff->days, " يوم\n";

// من نص لتاريخ
$parsed = DateTimeImmutable::createFromFormat('Y-m-d', '2026-12-25');
echo $parsed->format('l'), "\n";

// الطوابع الزمنية
echo $now->getTimestamp(), "\n";
