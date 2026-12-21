<?php

declare(strict_types=1);

abstract class Storage
{
    abstract public function save(string $key, array $data): void;

    public function saveMany(array $items): void
    {
        foreach ($items as $key => $data) {
            $this->save($key, $data);
        }
    }
}

class ArrayStorage extends Storage
{
    public array $items = [];

    public function save(string $key, array $data): void
    {
        $this->items[$key] = $data;
    }
}

$storage = new ArrayStorage();
$storage->saveMany(['a' => ['title' => 'مهمة'], 'b' => ['title' => 'تانية']]);

print_r($storage->items);
