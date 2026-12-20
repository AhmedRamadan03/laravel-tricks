<?php

// بعد: طول ما فيه نسخة من الجوب في الطابور، أي dispatch تاني لنفس المفتاح بيتلغى.
//
// محتاج كاش بيدعم atomic locks: redis، database، memcached، file.
// القفل مش بيطبق على الجوبات اللي جوه batch.
// لو عايز القفل يتفك أول ما الجوب يبدأ: ShouldBeUniqueUntilProcessing.

namespace App\Jobs;

use App\Mail\InvoiceMail;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendInvoiceEmail implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /** @var int */
    public $uniqueFor = 3600;

    public function __construct(public Order $order) {}

    public function uniqueId(): string
    {
        return 'invoice-mail:'.$this->order->id;
    }

    public function handle(): void
    {
        Mail::to($this->order->customer->email)->send(new InvoiceMail($this->order));
    }
}
