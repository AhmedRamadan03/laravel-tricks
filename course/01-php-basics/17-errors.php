<?php

declare(strict_types=1);

// استثناء مخصص
class TaskNotFound extends RuntimeException
{
}

function findTask(array $tasks, int $id): array
{
    foreach ($tasks as $task) {
        if ($task['id'] === $id) {
            return $task;
        }
    }

    throw new TaskNotFound("مفيش مهمة بالرقم {$id}");
}

try {
    findTask([['id' => 1]], 5);
} catch (TaskNotFound $e) {
    echo "خطأ متوقع: ", $e->getMessage(), "\n";
} catch (Throwable $e) {
    echo "خطأ تاني\n";
} finally {
    echo "ده بيتنفذ في كل الحالات\n";
}
