<?php

namespace App\Services;

use App\Enums\PaymentStatus;
use App\Helpers\ApiResponse;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Receipts;

class ReceiptService
{
    /**
     * Create a new class instance.
     */
    public function getAll()
    {
        return Receipts::orderByDesc('id')->get();
    }
    public function getById($id)
    {
        return Receipts::find($id);
    }
    public function create(array $data)
    {
        $invoice = Invoice::find($data['invoice_id']);
        if (!$invoice) {
            return ApiResponse::error('Invoice not found ');
        }
        $order = Order::find($invoice->order_id);

        $exchangeRate = $data['exchange_rate'] ?? 4000; // default 1$ = 4000 Riel
        $currency = $data['currency'] ?? 'USD';

        if ($currency === 'USD') {
            $amount = $data['amount']; // already in USD, no conversion
        } else {
            $amount = $data['amount'] / $exchangeRate; // convert Riel to USD
        }

        $receipt = Receipts::create([
            'invoice_id' => $invoice->id,
            'order_id' => $invoice->order_id,
            'issue_date' => $data['issue_date'] ?? now(),
            'amount' => $amount,
            'currency' => $currency,
            'payment_method' => $data['payment_method'] ?? 'cash',
            'exchange_rate' => $exchangeRate,
            'issue_uid' => $data['issue_uid'] ?? null,
        ]);

        // 2️⃣ Update invoice
        // $invoice->paid_amount += $receipt->amount;
        $invoice->paid_amount = ($invoice->paid_amount ?? 0) + $receipt->amount;
        if ($invoice->paid_amount == 0) {
            $invoice->payment_status_id = PaymentStatus::PENDING->value;
        } elseif ($invoice->paid_amount > 0 && $invoice->paid_amount < $invoice->total_amount) {
            $invoice->payment_status_id = PaymentStatus::PARTIAL->value;
        } else {
            $invoice->payment_status_id = PaymentStatus::PAID->value;
        }
        $invoice->save();

        // 3️⃣ Update order payment info
        if ($order) {
            $order->paid_amount = $invoice->paid_amount;
            $order->payment_method = $receipt->payment_method;
            $order->payment_status_id = $invoice->payment_status_id;
            $order->due_amount =  $order->total_amount -  $order->paid_amount;
            $order->save();
        }

        return $receipt;
    }
}
