<?php

// بعد: مفتاح واحد لكل تنانت، فمفيش نسختين بيشتغلوا مع بعض.
//
// releaseAfter: يرجّعه للطابور بعد 30 ثانية.
// expireAfter: يفك القفل لو الجوب علّق أو مات.
// مهم: كل مرة الجوب يترجّع دي محاولة، فـ tries=1 معناه إن الجوب مش هيتنفذ تاني خالص.
// لو أكتر من كلاس بيشاركوا نفس المفتاح: ->shared()

namespace App\Jobs;

use App\Services\TenantSync;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Queue\SerializesModels;

class SyncTenantData implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /** @var int */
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
