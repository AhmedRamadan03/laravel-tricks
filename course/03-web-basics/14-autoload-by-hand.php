<?php

declare(strict_types=1);

// نفس اللي composer بيعمله، في تمن سطور: App\Support\Clock → src/Support/Clock.php
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $file = __DIR__ . '/src/' . str_replace('\\', '/', $relative) . '.php';

    if (is_file($file)) {
        require $file;
    }
});

echo (new App\Support\Clock())->now()->format('Y-m-d H:i') . "\n";
echo 'اتحمل من: ' . (new ReflectionClass(App\Support\Clock::class))->getFileName() . "\n";
