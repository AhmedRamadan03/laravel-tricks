<?php

// بعد: طول ما فيه نسخة من الجوب في الطابور، أي dispatch تاني لنفس المفتاح بيتلغى.
// محتاج كاش بيدعم atomic locks (redis، database، memcached، file)، ومش بيطبق على الباتشات.
// عايز القفل يتفك أول ما الجوب يبدأ؟ ShouldBeUniqueUntilProcessing.

class SendInvoiceEmail implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $uniqueFor = 3600;

    public function __construct(public Order $order) {}

    public function uniqueId(): string
    {
        return 'invoice-mail:'.$this->order->id;
    }

    // ... handle() زي قبل
}
