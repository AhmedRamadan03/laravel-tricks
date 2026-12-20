<?php

// قبل: جوبين لنفس التنانت اشتغلوا في نفس اللحظة (ووركرين)،
// وبيعدلوا نفس الصفوف: صفوف مكررة، أو ملف تصدير بايظ.

class SyncTenantData implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $tenantId) {}

    public function handle(TenantSync $sync): void
    {
        $sync->run($this->tenantId);
    }
}
