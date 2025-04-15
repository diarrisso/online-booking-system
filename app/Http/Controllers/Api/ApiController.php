<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class ApiController extends Controller
{

    public function successResponse($data = [], string $message = "success", int $statusCode = 200): JsonResponse
    {
         return response()->json([
             'status' => true,
             'message' => $message,
             'data'=> $data
         ], $statusCode);
    }

    public function errorResponse(string $message = 'Error', int $statusCode = 400): JsonResponse
    {

        return response()->json([
            'status' => false,
             'message' => $message
        ],$statusCode);
    }

}
