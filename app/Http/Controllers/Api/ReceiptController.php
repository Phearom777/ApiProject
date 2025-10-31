<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Services\ReceiptService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ReceiptController extends Controller
{
    protected $receiptService;
    public function __construct(ReceiptService $receiptService)
    {
        $this->receiptService = $receiptService;
    }
    public function getAll()
    {
        return ApiResponse::success($this->receiptService->getAll());
    }
    public function getById($id)
    {
        $receipt = $this->receiptService->getById($id);
        if (!$receipt) {
            return ApiResponse::error('Customer not found');
        }
        return ApiResponse::success($receipt);
    }
    public function create(Request $request)
    {
        try {
            $validator = validator($request->all(), [
                'invoice_id' => 'required|exists:invoices,id',
                'amount' => 'required|numeric|min:0.01',
                'payment_method' => 'required|string|max:50',
                'currency' => 'nullable|string|max:10',
                'exchange_rate' => 'nullable|numeric|min:1',
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'data' => null,
                    'error' => true,
                    'status' => 'Unprocessable',
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ], 422);
            }
            $data = $validator->validated();
            $data['issue_uid'] = auth('sanctum')->id();
            Log::info($request->all());
            $receipt = $this->receiptService->create($data);
            return ApiResponse::success($receipt);
        } catch (Exception $e) {
            Log::error('Error creating receipt: ' . $e->getMessage());
            return ApiResponse::error('An error occurred while creating the receipt.');
        }
    }
}
