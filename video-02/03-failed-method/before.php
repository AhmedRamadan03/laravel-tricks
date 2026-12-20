<?php

// قبل: مفيش failed().
// الجوب بيفشل، صف بيتكتب في جدول failed_jobs، ومحدش بيعرف.
// بعد أسبوع بتفتح الجدول وتلاقي 47 صف متجمّعين.

namespace App\Jobs;

use App\Mail\InvoiceMail;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendInvoiceEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function handle(): void
    {
        Mail::to($this->order->customer->email)->send(new InvoiceMail($this->order));
    }
}
