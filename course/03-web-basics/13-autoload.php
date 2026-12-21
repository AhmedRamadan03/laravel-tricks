<?php

declare(strict_types=1);

// الملف اللي composer بيولده. سطر واحد، وبعده الكلاسات بقت متاحة.
require __DIR__ . '/vendor/autoload.php';

use App\Greeter;
use App\Support\Clock;

$greeter = new Greeter(new Clock());

echo $greeter->greet('أحمد') . "\n";
echo 'الكلاس ده جاي من: ' . (new ReflectionClass(Greeter::class))->getFileName() . "\n";
