<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
    
    // protected $meta;
    // public function __construct($resource, $meta = [])
    // {
    //     parent::__construct($resource);
    //     $this->meta = $meta;
    // }
    // public function toArray(Request $request): array
    // {
    //     return [
    //         'error' => $this->meta['error'] ?? false,
    //         'status' => $this->meta['status'] ?? 'OK',
    //         'message' => $this->meta['message'] ?? 'Success',
    //         'errors' => $this->meta['errors'] ?? [],
    //         'data' => $this->resource,
    //     ];
    // }
}
