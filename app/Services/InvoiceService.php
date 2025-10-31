<?php

namespace App\Services;

use App\Enums\PaymentStatus;
use App\Helpers\ApiResponse;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class InvoiceService
{
    /**
     * Create a new class instance.
     */
    public function getAll()
    {
        $invoice = Invoice::with(['order', 'customer'])->orderByDesc('id')->get();
        return $invoice;
    }
    public function getById($id)
    {
        return Invoice::with(['order', 'customer'])->find($id);
    }
    public function getAllWithSummary()
    {
        $invoices = Invoice::latest('id')->get();

        // Calculate total revenue (sum of all paid_amount)
        $totalRevenue = Invoice::sum('paid_amount');
        // Count total invoices
        $totalInvoices = Invoice::count();
        return [
            'summary' => [
                'total_invoices' => $totalInvoices,
                'total_revenue' => $totalRevenue,
            ],
            'invoices' => $invoices,
        ];
    }
}
