<?php

// بعد: الجوب بيبلّغ عن نفسه لما يفشل.
// لارافيل بينادي failed() بعد آخر محاولة فاشلة.
// ومش لازم تفتح الجدول: php artisan queue:failed / queue:retry all

class SendInvoiceEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 5;

    public function __construct(public Order $order) {}

    public function handle(): void
    {
        Mail::to($this->order->customer->email)
            ->send(new InvoiceMail($this->order));
    }

    public function failed(?Throwable $e): void
    {
        Log::critical('فشل إرسال فاتورة', [
            'order_id' => $this->order->id,
            'error' => $e?->getMessage(),
        ]);

        Notification::route('mail', config('app.admin_email'))
            ->notify(new JobFailed(static::class, $e?->getMessage()));
    }
}
