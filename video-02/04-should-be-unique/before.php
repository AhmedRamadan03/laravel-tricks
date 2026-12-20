<?php

// قبل: العميل داس مرتين على الزرار، أو الصفحة اتعاد تحميلها،
// فاتطلق نفس الجوب مرتين: إيميلين، وفاتورتين.

namespace App\Http\Controllers;

use App\Jobs\GenerateInvoicePdf;
use App\Jobs\SendInvoiceEmail;
use App\Models\Order;

class CheckoutController
{
    public function pay(Order $order)
    {
        $order->update(['status' => 'paid']);

        SendInvoiceEmail::dispatch($order);
        GenerateInvoicePdf::dispatch($order);

        return back()->with('status', 'تم الدفع');
    }
}
