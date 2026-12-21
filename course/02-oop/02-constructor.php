<?php

declare(strict_types=1);

class Task
{
    public function __construct(
        public readonly string $title,
        public bool $done = false,
    ) {
    }
}

$task = new Task('مراجعة الكود');
$task->done = true;

echo $task->title, "\n";
echo $task->done ? 'خلصت' : 'لسه', "\n";

// $task->title = 'حاجة تانية'; // خطأ: readonly
