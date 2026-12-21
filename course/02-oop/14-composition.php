<?php

declare(strict_types=1);

interface Logger
{
    public function log(string $message): void;
}

class EchoLogger implements Logger
{
    public function log(string $message): void
    {
        echo '[log] ', $message, "\n";
    }
}

class TaskService
{
    public function __construct(
        private Logger $logger,
    ) {
    }

    public function complete(string $title): void
    {
        $this->logger->log("خلصت: $title");
    }
}

// بنمرر الاعتماديات من بره، مش بنعملها جوه الكلاس
$service = new TaskService(new EchoLogger());
$service->complete('اكتب الحلقة');
