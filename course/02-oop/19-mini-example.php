<?php

declare(strict_types=1);

enum Status: string { case Todo = 'todo'; case Done = 'done'; }

final class Task
{
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly Status $status = Status::Todo,
        public readonly int $hours = 0,
    ) {}

    public function isDone(): bool { return $this->status === Status::Done; }
}

interface TaskRepository { public function all(): array; }

final class InMemoryTasks implements TaskRepository
{
    public function __construct(private array $tasks) {}
    public function all(): array { return $this->tasks; }
}

final class TaskReport
{
    public function __construct(private TaskRepository $repository) {}

    public function summary(): array
    {
        $tasks = $this->repository->all();
        $done = array_filter($tasks, fn (Task $t) => $t->isDone());

        return [
            'total' => count($tasks), 'done' => count($done),
            'hours' => array_sum(array_map(fn (Task $t) => $t->hours, $done)),
            'titles' => array_values(array_map(fn (Task $t) => $t->title, $done)),
        ];
    }
}

$tasks = [new Task(1, 'اكتب السكريبت', Status::Done, 3), new Task(2, 'راجع الكود', Status::Todo, 2)];

echo json_encode((new TaskReport(new InMemoryTasks($tasks)))->summary(),
    JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
