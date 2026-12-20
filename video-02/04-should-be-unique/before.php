<?php

// قبل: العميل داس مرتين على الزرار، أو الصفحة اتعاد تحميلها،
// فاتطلق نفس الجوب مرتين: إيميلين، وفاتورتين.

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
