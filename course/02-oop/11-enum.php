<?php

declare(strict_types=1);

enum Status: string
{
    case Todo = 'todo';
    case Done = 'done';

    public function label(): string
    {
        return match ($this) {
            self::Todo => 'لسه',
            self::Done => 'خلصت',
        };
    }

    public static function fromLabel(string $label): self
    {
        return $label === 'خلصت' ? self::Done : self::Todo;
    }
}

$status = Status::from('done');

echo $status->label(), "\n";
echo Status::Todo->value, "\n";
echo Status::fromLabel('خلصت')->name, "\n";
