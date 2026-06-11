<?php

namespace App\Classes;

use Fig\Http\Message\StatusCodeInterface;
use Illuminate\Http\Exceptions\HttpResponseException;

class ApiResponseClass {

    public static function sendError(
        string $message,
        int $code = StatusCodeInterface::STATUS_BAD_REQUEST
    ) {
        throw new HttpResponseException(
            response(
                content: [
                    'success' => false,
                    'message' => $message,
                ],
                status: $code,
            ),
        );
    }

    public static function sendResponse(
        $result,
        $message = "request successfully processed",
        $code = StatusCodeInterface::STATUS_OK,
        array $token = []
    ) {
        return response(
            content: [
                'success' => true,
                'message' => $message,
                'result' => $result
            ],
            headers: $token,
            status: $code,
        );
    }
}
