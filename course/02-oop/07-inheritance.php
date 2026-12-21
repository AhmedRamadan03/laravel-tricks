<?php

declare(strict_types=1);

class Model
{
    public function __construct(protected array $attributes = [])
    {
    }

    public function get(string $key): mixed
    {
        return $this->attributes[$key] ?? null;
    }
}

class Task extends Model
{
    public function title(): string
    {
        return (string) $this->get('title');
    }

    public function toArray(): array
    {
        return ['title' => $this->title()] + $this->attributes;
    }
}

$task = new Task(['title' => 'اكتب الحلقة', 'hours' => 3]);

echo $task->title(), "\n";
print_r($task->toArray());
