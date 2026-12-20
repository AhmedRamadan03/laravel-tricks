<?php

// بعد: خمس محاولات بفواصل متزايدة (بالثواني): 10، 60، 300، 900.
// فشل الشبكة مؤقت؟ لارافيل هيعيد لوحده بدل ما الإيميل يضيع.
// لارافيل 13: نفس الإعداد كـ #[Tries(5)] و #[Backoff(10, 60, 300, 900)]

class SendInvoiceEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /** @var int */
    public $tries = 5;

    /** @var array<int, int> */
    public $backoff = [10, 60, 300, 900];

    public function __construct(public Order $order) {}

    public function handle(): void
    {
        Mail::to($this->order->customer->email)
            ->send(new InvoiceMail($this->order));
    }
}
