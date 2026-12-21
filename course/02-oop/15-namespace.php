<?php

declare(strict_types=1);

namespace App\Models;

class Task
{
    public function __construct(public string $title)
    {
    }

    public function slug(): string
    {
        return str_replace(' ', '-', $this->title);
    }
}

namespace App\Services;

use App\Models\Task;

class TaskService
{
    public function make(string $title): Task
    {
        return new Task($title);
    }
}

namespace Main;

use App\Services\TaskService;

$service = new TaskService();
echo $service->make('اكتب الحلقة')->slug(), "\n";
