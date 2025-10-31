<?php

namespace App\Http\Controllers\APi;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Services\CustomerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class CustomerController extends Controller
{
    protected $CustomerService;
    public function __construct(CustomerService $customerService)
    {
        $this->CustomerService = $customerService;
    }
    public function getAll()
    {
        $customers = $this->CustomerService->getAll();
        return ApiResponse::success($customers);
    }
    public function getById($id)
    {
        $customer = $this->CustomerService->getById($id);
        if (!$customer) {
            return ApiResponse::error('Customer not found');
        }
        return ApiResponse::success($customer);
    }
    public function create(Request $request)
    {
        $validator = validator($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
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
        $customer = $this->CustomerService->create($data);
        return ApiResponse::success($customer);
    }
    public function update(Request $request, $id)
    {
        // sometimes = update only have requst field and stay the old value for not request field
        $validator = validator($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:customers,email,',
            'phone' => 'sometimes|required|string|max:20',
            'address' => 'sometimes|required|string',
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
        $customer = $this->CustomerService->update($id, $data);
        if(!$customer){
            return ApiResponse::error('Customer not found');
        }
        return ApiResponse::success($customer);
    }
    public function delete($id)
    {
        $customers = $this->CustomerService->delete($id);
        if (!$customers) {
            return ApiResponse::error('Customer not found');
        }
        return ApiResponse::success($customers, 'Customer delete successfully');
    }
}
