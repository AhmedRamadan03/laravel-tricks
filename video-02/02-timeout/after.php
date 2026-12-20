<?php

// بعد: وقت صريح للجوب، وفشل صريح لما يعدي الوقت بدل ما يعيد من الأول.
//
// مهم: وقت الووركر (--timeout) لازم يكون أكبر من وقت الجوب،
// وإلا الووركر هو اللي هيقتل العملية قبل ما الجوب يعرف إنه خلص.
// مثال: php artisan queue:work --timeout=660

namespace App\Jobs;

use App\Services\ProductImporter;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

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
