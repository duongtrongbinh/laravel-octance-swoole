<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class ResponseHelper
{
    /**
     * @param mixed $data
     * @param array $headers
     * @return JsonResponse
     */
    public static function jsonResponse($data, $code, array $headers = []): JsonResponse
    {
        $headers['Content-Type'] = 'application/json';

        return response()->json($data, $code, $headers);
    }

    /**
     *
     * @param mixed $data
     * @param  $code
     * @param string|null $message
     * @return JsonResponse
     */
    public static function success($data, ?int $code = Response::HTTP_OK, ?string $message = null): JsonResponse
    {
        $response = [
            'code' => $code,
            'success' => true,
        ];
        if ($message) {
            $response['message'] = $message;
        }
        if ($data) {
            $response['data'] = $data;
        }

        return static::jsonResponse($response, $code);
    }

    public static function successWithPagination($data, ?int $code = Response::HTTP_OK): JsonResponse
    {
        $response = [
            'code' => $code,
            'success' => true,
            'data' => $data,
            'pagination' => [
                'total' => $data->total(),
                'per_page' => $data->perPage(),
                'current_page' => $data->currentPage(),
                'last_page' => $data->lastPage(),
            ],
        ];

        return static::jsonResponse($response, $code);
    }

    /**
     * @param string $message
     * @param  $code
     * @return JsonResponse
     */
    public static function error(string $message, ?int $code = Response::HTTP_NOT_FOUND): JsonResponse
    {
        $response = [
            'code' => $code,
            'success' => false,
            'message' => $message
        ];
        return static::jsonResponse($response, $code);
    }
}
