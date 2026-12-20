<?php

// بعد: وقت صريح للجوب، وفشل صريح لما يعدي الوقت بدل ما يعيد من الأول.
// وقت الووركر (--timeout) لازم يكون أكبر من وقت الجوب، وإلا هو اللي هيقتله:
// php artisan queue:work --timeout=660

class ImportProducts implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /** @var int */
    public $timeout = 600;

    /** @var bool */
    public $failOnTimeout = true;

    /** @var int */
    public $tries = 1;

    public function __construct(public string $path) {}

    public function handle(ProductImporter $importer): void
    {
        $importer->fromPath($this->path);
    }
}
