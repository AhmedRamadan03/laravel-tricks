<?php

declare(strict_types=1);

class Task
{
    public const STATUS_TODO = 'todo';
    public const STATUS_DONE = 'done';

    public function __construct(
        public string $title,
        public string $status = self::STATUS_TODO,
    ) {
    }

    public function isDone(): bool
    {
        return $this->status === self::STATUS_DONE;
    }
}

$task = new Task('نشر الحلقة', Task::STATUS_DONE);

echo $task->status, "\n";
echo $task->isDone() ? 'true' : 'false', "\n";
