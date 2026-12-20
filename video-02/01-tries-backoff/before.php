<?php

// قبل: الجوب من غير أي إعداد للمحاولات.
// لارافيل بيحاول مرة واحدة بس افتراضياً: سيرفر الإيميل ياخد غفوة ثانية،
// الجوب يموت، والإيميل ميتشحتش خلاص، ومحدش بيعيده.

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
