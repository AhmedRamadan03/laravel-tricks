<?php

// بعد: مفتاح واحد لكل تنانت، فمفيش نسختين بيشتغلوا مع بعض.
// releaseAfter: يرجّعه للطابور بعد 30 ثانية. expireAfter: يفك القفل لو الجوب علّق.
// مهم: كل release بيتحسب محاولة، فـ tries=1 معناه إن الجوب مش هيتنفذ تاني.

class SyncTenantData implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 5;

    public function __construct(public int $tenantId) {}

    public function middleware(): array
    {
        return [
            (new WithoutOverlapping('sync:tenant:'.$this->tenantId))
                ->releaseAfter(30)
                ->expireAfter(900),
        ];
    }

    public function handle(TenantSync $sync): void
    {
        $sync->run($this->tenantId);
    }
}
