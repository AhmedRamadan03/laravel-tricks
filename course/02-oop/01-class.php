<?php

declare(strict_types=1);

class Task
{
    public string $title;
    public bool $done = false;

    public function complete(): void
    {
        $this->done = true;
    }

    public function label(): string
    {
        return $this->done ? 'خلصت' : 'لسه';
    }
}

$task = new Task();
$task->title = 'اكتب السكريبت';

echo $task->title, ' - ', $task->label(), "\n";
$task->complete();
echo $task->title, ' - ', $task->label(), "\n";
