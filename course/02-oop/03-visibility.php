<?php

declare(strict_types=1);

class Counter
{
    private int $count = 0;
    protected int $step = 1;

    public function increment(): void
    {
        $this->count += $this->step;
    }

    public function value(): int
    {
        return $this->count;
    }
}

$c = new Counter();
$c->increment();
$c->increment();

echo $c->value(), "\n";
// echo $c->count;  // خطأ: private
