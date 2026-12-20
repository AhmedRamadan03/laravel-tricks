<?php

// الجوب اللي جوه الـ batch لازم ياخد trait الـ Batchable،
// عشان يعرف إن الـ batch اتلغى ويكمّل أو يقف.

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
