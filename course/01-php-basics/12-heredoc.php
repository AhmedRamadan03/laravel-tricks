<?php

declare(strict_types=1);

$name = 'أحمد';
$episodes = 20;

// heredoc: نص طويل من غير تهريب
$message = <<<TEXT
أهلاً {$name}
الكورس {$episodes} حلقة
والكود كله على جيت هاب
TEXT;

echo $message, "\n";

// nowdoc: نفس الشكل بس من غير متغيرات
$sql = <<<'SQL'
select * from tasks where status = 'todo'
SQL;

echo $sql, "\n";
