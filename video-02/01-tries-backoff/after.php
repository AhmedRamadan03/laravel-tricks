<?php

// بعد: خمس محاولات بفواصل متزايدة (بالثواني): 10، 60، 300، 900.
// فشل الشبكة مؤقت؟ لارافيل هيعيد لوحده بدل ما الإيميل يضيع.
//
// على لارافيل 13 ممكن بدل الخصائص:
// #[Tries(5)] #[Backoff(10, 60, 300, 900)] فوق الكلاس (Illuminate\Queue\Attributes).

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
