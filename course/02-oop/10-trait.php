<?php

declare(strict_types=1);

trait HasTimestamps
{
    protected ?string $createdAt = null;

    public function touch(): void
    {
        $this->createdAt = date('Y-m-d H:i');
    }

    public function createdAt(): ?string
    {
        return $this->createdAt;
    }
}

class Task
{
    use HasTimestamps;

    public function __construct(public string $title)
    {
    }
}

$task = new Task('اكتب الحلقة');
$task->touch();

echo $task->title, ' - ', $task->createdAt(), "\n";
