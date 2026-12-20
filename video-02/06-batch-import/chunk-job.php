<?php

// الجوب اللي جوه الـ batch لازم ياخد trait الـ Batchable،
// عشان يقدر يعرف إن الـ batch اتلغى ويكمّل أو يقف.

namespace App\Jobs;

use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ImportProductsChunk implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public array $rows, public int $importId) {}

    public function handle(): void
    {
        if ($this->batch()?->cancelled()) {
            return;
        }

        // إدخال الصفوف
    }
}
