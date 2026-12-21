<?php

declare(strict_types=1);

class Task
{
    public static int $count = 0;

    public function __construct(public string $title)
    {
        self::$count++;
    }

    public static function make(string $title): static
    {
        return new static($title);
    }
}

Task::make('أول مهمة');
Task::make('تاني مهمة');

echo Task::$count, "\n";
echo Task::make('تالتة')->title, "\n";
