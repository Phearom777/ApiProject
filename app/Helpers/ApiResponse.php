<?php

namespace App\Helpers;

use Illuminate\Database\Eloquent\Casts\Json;
use Illuminate\Http\JsonResponse;

class ApiResponse
{
    protected $data;
    protected $message;
    protected $errors;
    protected $status;
    protected $error;
    protected $statusCode;

    public function __construct(
        $data = null,
        string $message = 'Success',
        array $errors = [],
        string $status = 'OK',
        bool $error = false,
        int $statusCode = 200
    ) {
        $this->data = $data;
        $this->message = $message;
        $this->errors = $errors;
        $this->status = $status;
        $this->error = $error;
        $this->statusCode = $statusCode;
    }
    public static function responseFmt(mixed $data, bool $error, string $status, string $message, array $errors, int $statuscode)
    {
        return response()->json([
            'error' => $error,
            'status' => $status,
            'message' => $message,
            'errors' => $errors,
            'data' => $data,
        ], $statuscode);
    }
    /**
     * Send the JSON response.
     */
    public function send(): JsonResponse
    {
        return self::responseFmt(
            $this->data,
            $this->error,
            $this->status,
            $this->message,
            $this->errors,
            $this->statusCode
        );
    }

    /**
     * Static helper for success.
     */
    public static function success($data = null, string $message = 'Success', int $statusCode = 200): JsonResponse
    {
        return self::responseFmt($data, false, 'OK', $message, [], $statusCode);
    }
    public static function validateFail(string $message = 'Success'): JsonResponse
    {
        return self::responseFmt(null, true, 'Unprocessable', $message, [], 422);
    }
    public static function error(string $message, array $errors = [], string  $status = 'FAIL', int $statusCode = 400): JsonResponse
    {
        return self::responseFmt(null, true, $status, $message, $errors, $statusCode);
    }
}
