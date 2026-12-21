<?php

declare(strict_types=1);

interface Repository
{
    public function all(): array;
    public function find(int $id): ?array;
}

interface Countable2
{
    public function count(): int;
}

class InMemoryTasks implements Repository, Countable2
{
    public function __construct(private array $tasks = []) {}

    public function all(): array { return $this->tasks; }

    public function find(int $id): ?array { return $this->tasks[$id] ?? null; }

    public function count(): int { return count($this->tasks); }
}

$repo = new InMemoryTasks([1 => ['title' => 'مهمة']]);

echo $repo->count(), "\n";
echo $repo->find(1)['title'], "\n";
echo $repo->find(9) === null ? 'مفيش' : 'موجود', "\n";
