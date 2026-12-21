<?php

declare(strict_types=1);

// مكتبة نزلت بـ composer، مش كود مكتوب هنا.
require __DIR__ . '/vendor/autoload.php';

use Psr\Log\AbstractLogger;
use Psr\Log\LogLevel;

final class EchoLogger extends AbstractLogger
{
    public array $lines = [];

    public function log($level, string|\Stringable $message, array $context = []): void
    {
        $this->lines[] = strtoupper((string) $level) . ' — ' . $message;
    }
}

$logger = new EchoLogger();
$logger->info('المهمة اتضافت', ['id' => 1]);
$logger->log(LogLevel::ERROR, 'الفيديو مش موجود');

foreach ($logger->lines as $line) {
    echo $line . "\n";
}

echo "\nالكلاس الأساسي جاي من: " . (new ReflectionClass(AbstractLogger::class))->getFileName() . "\n";
