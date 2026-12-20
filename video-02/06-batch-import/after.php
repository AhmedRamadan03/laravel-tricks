<?php

// بعد: batch واحد، ليه then و catch و finally، ونسبة تقدم من 0 لـ 100.
//
// محتاج جدول واحد: php artisan make:queue-batches-table

use App\Jobs\ImportProductsChunk;
use App\Models\Import;
use Illuminate\Bus\Batch;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use Throwable;

$importId = $import->id;

$chunks = $rows->chunk(500)
    ->map(fn ($chunk) => new ImportProductsChunk($chunk->all(), $importId))
    ->all();

$batch = Bus::batch($chunks)
    ->name('import:'.$importId)
    ->then(fn () => Import::whereKey($importId)->update(['status' => 'done']))
    ->catch(fn (Batch $batch, Throwable $e) => Import::whereKey($importId)
        ->update(['status' => 'failed', 'error' => $e->getMessage()]))
    ->finally(fn () => Log::info('import finished', ['import' => $importId]))
    ->dispatch();

$import->update(['batch_id' => $batch->id]);

// بعدين في أي مكان (صفحة العميل مثلاً)
$progress = Bus::findBatch($import->batch_id)?->progress();
