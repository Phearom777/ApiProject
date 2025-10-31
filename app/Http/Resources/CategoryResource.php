<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */




    public function toArray(Request $request){
        return $this->resource;
    }
    public function with($request){
        return[
            'error' => $this->additional['error'] ?? false,
            'status' => $this->additional['status'] ?? 'OK',
            'message' => $this->additional['message'] ?? 'Success',
            'errors' => $this->additional['errors'] ?? [],
        ];
    }
   
}
