<?php

// قبل: استيراد ملف كبير من غير timeout.
// الووركر بيقتل الجوب عند 60 ثانية (الافتراضي في config/queue.php)،
// الجوب بيرجع الطابور ويتنفذ من الأول: نص البيانات دخل مرتين ونصها لأ.

class ImportProducts implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public string $path) {}

    public function handle(ProductImporter $importer): void
    {
        $importer->fromPath($this->path);
    }
}
