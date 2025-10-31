<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Services\InvoiceService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class InvoiceController extends Controller
{
    protected $invoiceService;
    public function __construct(InvoiceService $invoiceService)
    {
        $this->invoiceService = $invoiceService;
    }
    public function revenue ()
    {
        $result = $this->invoiceService->getAllWithSummary();

        return ApiResponse::success($result);
    }
    public function getAll()
    {
        $invoice = $this->invoiceService->getAll();
        return ApiResponse::success($invoice);
    }

    public function getById($id)
    {
        $invoice = $this->invoiceService->getById($id);
        if (!$invoice) {
            return ApiResponse::error('Invoice not found');
        }
        return ApiResponse::success($invoice);
    }
}
