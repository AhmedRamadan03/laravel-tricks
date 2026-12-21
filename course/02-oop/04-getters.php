<?php

declare(strict_types=1);

class Task
{
    private string $title = '';

    public function setTitle(string $title): void
    {
        $title = trim($title);

        if ($title === '') {
            throw new InvalidArgumentException('العنوان ما ينفعش يكون فاضي');
        }

        $this->title = $title;
    }

    public function title(): string
    {
        return $this->title;
    }
}

$task = new Task();
$task->setTitle('  راجع الـ pull request  ');
echo $task->title(), "\n";

try {
    $task->setTitle('   ');
} catch (InvalidArgumentException $e) {
    echo 'خطأ: ', $e->getMessage(), "\n";
}
