<?php

// بعد: وقت صريح للجوب، وفشل صريح لما يعدي الوقت بدل ما يعيد من الأول.
// وقت الووركر (--timeout) لازم يكون أكبر من وقت الجوب، وإلا هو اللي هيقتله:
// php artisan queue:work --timeout=660

class ImportProducts implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 600;

    public $failOnTimeout = true;

    public $tries = 1;

    public function __construct(public string $path) {}

    public function handle(ProductImporter $importer): void
    {
        $importer->fromPath($this->path);
    }
}
