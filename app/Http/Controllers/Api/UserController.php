<?php

namespace App\Http\Controllers\APi;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function register(Request $request)
    {
        $validator = validator($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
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
        $inputs = $validator->validated();
        User::create($inputs);
        return new  UserResource($inputs);
    }
    public function login(Request $request)
    {
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'data' => null,
                'error' => true,
                'status' => 'Unauthorized',
                'message' => 'Incorrect Username or Password',
                'errors' => []
            ], 401);
        }
        // Get the logged-in user
        $user = $request->user();
        $token = $user->createToken($user->name)->plainTextToken;
        // Return success
        return new UserResource([
            'user' => $user,
            'token' => $token,
        ]);
    }
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        if (!$request->user()) {
            return ApiResponse::error('User not found');
        }
        return response()->json([
            'data' => null,
            'error' => false,
            'status' => 'Success',
            'message' => 'Logged out successfully',
        ]);
    }
}
