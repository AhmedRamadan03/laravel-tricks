<?php

// قبل: مفيش failed().
// الجوب بيفشل، صف بيتكتب في جدول failed_jobs، ومحدش بيعرف.
// بعد أسبوع بتفتح الجدول وتلاقي 47 صف متجمّعين.

class SendInvoiceEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function handle(): void
    {
        Mail::to($this->order->customer->email)
            ->send(new InvoiceMail($this->order));
    }
}
