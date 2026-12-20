<?php

// قبل: جوبين لنفس التنانت اشتغلوا في نفس اللحظة (ووركرين)،
// وبيعدلوا نفس الصفوف: صفوف مكررة، أو ملف تصدير بايظ.

namespace App\Jobs;

use App\Services\TenantSync;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SyncTenantData implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $tenantId) {}

    public function handle(TenantSync $sync): void
    {
        $sync->run($this->tenantId);
    }
}
