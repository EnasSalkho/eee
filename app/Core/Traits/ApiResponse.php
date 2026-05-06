<?php

namespace App\Core\Traits;

trait ApiResponse
{
    public function successResponse($data, $message = 'Success', $code = 200)
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    public function errorResponse($message = 'Error', $code = 400, $errors = [])
    {
        return response()->json([
            'status' => $code,
            'message' => $message,
            'errors' => $errors,
        ],$code);
    }
}
