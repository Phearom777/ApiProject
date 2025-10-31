<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TestResource;
class TestController extends Controller
{
    public function index()
    {
        $data = [
            [
                'id' => 1,
                'name' => 'Eav Phearom',
                'email' => 'phearom@example.com',
                'role' => 'admin',
            ],
            [
                'id' => 2,
                'name' => 'Phearom',
                'email' => 'phearom@example.com',
                'role' => 'user',
            ],
            [
                'id' => 3,
                'name' => 'Phearom',
                'email' => 'phearom12@example.com',
                'role' => 'admin',
            ],
        ];
        return new TestResource($data);
    }
}
