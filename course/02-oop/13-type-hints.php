<?php

declare(strict_types=1);

class Task
{
    public function __construct(
        public readonly string $title,
        public readonly int|string $id,
        public ?string $note = null,
    ) {
    }

    public function hours(?int $fallback = null): ?int
    {
        return $fallback;
    }
}

$task = new Task('مهمة', 7);

echo $task->id, "\n";
echo $task->note ?? 'مفيش ملاحظة', "\n";
echo $task->hours(3), "\n";
echo $task->hours() === null ? 'null' : 'قيمة', "\n";
