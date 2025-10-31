<?php

namespace App\Exceptions;

use App\Helpers\ApiResponse;
use Illuminate\Support\Facades\Log; 
use Exception;
use Symfony\Component\Routing\Exception\RouteNotFoundException;
use Throwable;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\AuthenticationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
class Handler extends Exception
{
    public function render($request,Throwable $exception)
    {
        if($exception instanceof ValidationException){
            return ApiResponse::error(
                $exception->validator->errors()->first(),
                $exception->errors(),
                'Validation Falided',
                422
            );
        }
        if($exception instanceof RouteNotFoundException){
            return ApiResponse::error(
                'Unauthenticated',
                [],
                'Unauthorized',
                401
            );  
        }
        if($exception instanceof AuthenticationException){
            return ApiResponse::error(
                'Unauthenticated',
                [],
                'Unauthorized',
                401
            );  
        }
        // ensures the response has the right HTTP status code depending on the type of exception.
        $status = $exception instanceof HttpException ? $exception->getStatusCode() : 500;
        
        return ApiResponse::error(
            $exception->getMessage(),
            [],
            'Error',
            $status
        );
    }
    
    protected function unauthenticated($request,AuthenticationException $exception){
        return response()->json([
            'data' => null,
            'error' => true,
            'status' => 'Unauthorized',
            'message' => 'Unauthenticated',
            'errors' => [],
        ], 401);
    
    }
}
