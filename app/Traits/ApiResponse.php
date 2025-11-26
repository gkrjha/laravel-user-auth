<?php

namespace App\Traits;

trait ApiResponse
{
    protected function success($message, $data = [], $status = 200)
    {
        return response()->json(array_merge([
            'message' => $message,
        ], $data), $status);
    }
}
