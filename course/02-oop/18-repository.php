<?php

declare(strict_types=1);

interface TaskRepository
{
    public function all(): array;
    public function add(string $title): void;
}

class ArrayTasks implements TaskRepository
{
    private array $tasks = [];
    public function all(): array { return $this->tasks; }
    public function add(string $title): void { $this->tasks[] = $title; }
}

class FileTasks implements TaskRepository
{
    public function __construct(private string $path) { file_put_contents($path, '[]'); }
    public function all(): array { return json_decode(file_get_contents($this->path), true); }

    public function add(string $title): void
    {
        $tasks = $this->all();
        $tasks[] = $title;
        file_put_contents($this->path, json_encode($tasks, JSON_UNESCAPED_UNICODE));
    }
}

function run(TaskRepository $repo): void
{
    $repo->add('اكتب الحلقة');
    $repo->add('راجع الكود');
    echo implode(' | ', $repo->all()), "\n";
}

run(new ArrayTasks());
$path = sys_get_temp_dir() . '/tasks-oop.json';
run(new FileTasks($path));
unlink($path);
