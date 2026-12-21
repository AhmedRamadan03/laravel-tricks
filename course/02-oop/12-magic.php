<?php

declare(strict_types=1);

class Task
{
    public function __construct(
        private string $title,
        private bool $done = false,
    ) {
    }

    public function __toString(): string
    {
        return $this->title . ($this->done ? ' ✔' : '');
    }

    public function __get(string $name): mixed
    {
        return match ($name) {
            'title' => $this->title,
            'done' => $this->done,
            default => throw new InvalidArgumentException("مفيش خاصية اسمها $name"),
        };
    }
}

$task = new Task('اكتب الحلقة', true);

echo $task, "\n";
echo $task->title, "\n";
echo $task->done ? 'خلصت' : 'لسه', "\n";
