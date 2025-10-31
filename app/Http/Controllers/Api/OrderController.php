<?php

namespace App\Http\Controllers\APi;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Services\OrderService;
use Exception;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    protected $orderService;
    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }
    public function getAll()
    {
        $orders = $this->orderService->getAll();
        return ApiResponse::success($orders);
    }
    public function getById($id)
    {
        $order = $this->orderService->getById($id);
        if (!$order) {
            return ApiResponse::error('Order not found');
        }
        return ApiResponse::success($order);
    }

    //  use to get order sumary before payment
    public function getOrderSummary($customer_id)
    {
        $order_summary = $this->orderService->getOrderSummary($customer_id);
        if (!$order_summary) {
            return ApiResponse::error("No order found for this customer.");
        }
        return ApiResponse::success($order_summary);
    }
    public function getOrderCompleted($id)
    {

        $order=$this->orderService->getOrderCompleted($id);

        if (!$order) {
            return ApiResponse::error('No completed orders found for this customer.');
        }

        return ApiResponse::success($order);
       

    }



    public function create(Request $request)
    {
        try {
            $validator = validator($request->all(), [
                'customer_id' => 'required|exists:customers,id',
                'discount' => 'nullable|numeric|min:0',
                'discount_type' => ['nullable'],
                'tax' => 'nullable|numeric|min:0',
                'paid_amount' => 'nullable|numeric|min:0',
                'payment_method' => 'nullable|string|max:50',
                'status' => 'nullable|string|max:50',
                'items' => 'required|array|min:1',
                'items.*.product_id' => 'required|exists:products,id',
                'items.*.quantity' => 'required|integer|min:1',
            ]);
            // log::info($request->all());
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
            $order = $this->orderService->create($data);
            return ApiResponse::success($order);
        } catch (Exception $e) {
            Log::error('Error create order: ' . $e->getMessage());
            return ApiResponse::error('An error occurred while creating the order.');
        }
    }
    public function update(Request $request, $id)
    {
        $validator = validator($request->all(), [
            'status' => 'required|string|max:255',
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
        $order = $this->orderService->update($id, $data);
        if (!$order) {
            return ApiResponse::error('Order not found');
        }

        return ApiResponse::success($data, 'Order update successfully');
    }
}
