<?php

declare(strict_types=1);

class TaskNotFound extends RuntimeException
{
}

class Repository
{
    public function __construct(private array $tasks = [])
    {
    }

    public function findOrFail(int $id): array
    {
        if (! isset($this->tasks[$id])) {
            throw new TaskNotFound("مفيش مهمة بالرقم $id");
        }

        return $this->tasks[$id];
    }
}

$repo = new Repository([1 => ['title' => 'مهمة']]);

try {
    print_r($repo->findOrFail(1));
    $repo->findOrFail(5);
} catch (TaskNotFound $e) {
    echo 'مش لاقي: ', $e->getMessage(), "\n";
} finally {
    echo 'ده بيتنفذ في كل الحالات', "\n";
}
