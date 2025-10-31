<?php

namespace App\Http\Controllers\APi;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\UserResource;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CategoryController extends Controller
{
    protected $categoryService;
    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }
    public function getAll()
    {
        $category = $this->categoryService->getAll();
        return ApiResponse::success($category);
    }
    public function getById($id)
    {
        $category = $this->categoryService->getById($id);
        if (!$category) {
            return ApiResponse::error('Category not found');
        }
        return ApiResponse::success($category);
    }
    public function create(Request $request)
    {
        $validator = validator($request->all(), [
            'name' => 'required|string|max:255',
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
        $category=$this->categoryService->create($data);
        return ApiResponse::success($category);
    }
    public function update(Request $request,$id)
    {
        $validator = validator($request->all(), [
            'name' => 'required|string|max:255',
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
        $category=$this->categoryService->update($id, $data);
        if(!$category){
            return ApiResponse::error('Category not found');
        }
        
        return ApiResponse::success($data,'Category update successfully');
    }
     public function delete($id){
        $category = $this->categoryService->delete($id);
        if(!$category){
            return ApiResponse::error('Category not found');
        }
        return ApiResponse::success($category,'Category delete successfully');
    }
}
