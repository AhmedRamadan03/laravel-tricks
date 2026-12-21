<?php

declare(strict_types=1);

namespace App;

use App\Support\Clock;

final class Greeter
{
    public function __construct(private Clock $clock) {}

    public function greet(string $name): string
    {
        return "أهلاً {$name}، الساعة دلوقتي {$this->clock->now()->format('H:i')}";
    }
}
