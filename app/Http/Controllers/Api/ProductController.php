<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    protected $productService;
    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function getAll()
    {
        $products = $this->productService->getAll();
        return  ApiResponse::success($products);
    }
    public function getById($id)
    {
        $product = $this->productService->getById($id);
        if (!$product) {
            return ApiResponse::error('Product not found');
        }
        return ApiResponse::success($product);
    }

    public function create(Request $request)
    {
        try {
            $validator = validator($request->all(), [
                'category_id' => 'required|exists:categories,id',
                'name' => 'required|string|max:100',
                'code' => 'required|string|max:50',
                'qty' => 'required|numeric|min:0',
                'price' => 'required|numeric|min:0',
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
            // get logged in user id
            // $user = Auth::id();
            $user = Auth('sanctum')->id();
            $data['create_uid'] = $user;
            $data['update_uid'] = $user;
            $product=$this->productService->create($data);
            return ApiResponse::success($product);
        } catch (\Exception $e) {
            Log::error('Error creating product: ' . $e->getMessage());
            return ApiResponse::error('An error occurred while creating the product.');
        }
    }

    public function update(Request $request, $id)
    {
        $validator = validator($request->all(), [
            'category_id' => 'sometimes|required|exists:categories,id',
            'name' => 'sometimes|required|string|max:100',
            'code' => 'sometimes|required|string|max:50',
            'qty' => 'sometimes|required|numeric|min:0',
            'price' => 'sometimes|required|numeric|min:0',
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
        $user = Auth('sanctum')->id();
        $data['update_uid'] = $user;

        $product=$this->productService->update($id, $data);
         if (!$product) {
            return ApiResponse::error('Product not found');
        }
        return ApiResponse::success($data,'Product delete successfully');
    }

    
    public function delete($id)
    {
        $product = $this->productService->delete($id);
        if (!$product) {
            return ApiResponse::error('Product not found');
        }
        return ApiResponse::success($product,'Product delete successfully');
    }
}
