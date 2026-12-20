<?php

// بعد: الجوب بيبلّغ عن نفسه لما يفشل.
// لارافيل بينادي failed() بعد آخر محاولة فاشلة.
// ومش لازم تفتح الجدول بنفسك: php artisan queue:failed / queue:retry all

namespace App\Jobs;

use App\Mail\InvoiceMail;
use App\Models\Order;
use App\Notifications\JobFailed;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Throwable;

class SendInvoiceEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /** @var int */
    public $tries = 5;

    public function __construct(public Order $order) {}

    public function handle(): void
    {
        Mail::to($this->order->customer->email)->send(new InvoiceMail($this->order));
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
