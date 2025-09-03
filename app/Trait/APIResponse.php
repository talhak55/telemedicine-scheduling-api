<?php

namespace App\Trait;

use Error;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

trait APIResponse
{
    protected function respondWithResource(JsonResource $resource, $message = null, int $statusCode = Response::HTTP_OK, array $headers = []): JsonResponse
    {
        return $this->apiResponse(
            [
                'success' => true,
                'result' => $resource,
                'message' => $message
            ],
            $statusCode,
            $headers
        );
    }

    public function parseGivenData($data = [], int $statusCode = Response::HTTP_OK, array $headers = []): array
    {
        if (!isset($data['success'])) {
            $data['success'] = true;
        }

        $responseStructure = [
            'message' => $data['message'] ?? ($data['success'] ? __('messages.success') : __('messages.failed')),
            'result' => $data['result'] ?? null,
        ];

        if (isset($data['errors'])) {
            $responseStructure['errors'] = $data['errors'];
        }

        if (isset($data['alerts'])) {
            $responseStructure['alerts'] = $data['alerts'];
        }

        if (isset($data['metadata'])) {
            $responseStructure['metadata'] = $data['metadata'];
        }

        $statusCode = $data['status'] ?? $statusCode;

        if (isset($data['exception']) && ($data['exception'] instanceof Error || $data['exception'] instanceof Exception)) {
            if (config('app.env') !== 'production') {
                $responseStructure['exception'] = [
                    'message' => $data['exception']->getMessage(),
                    'file' => $data['exception']->getFile(),
                    'line' => $data['exception']->getLine(),
                    'code' => $data['exception']->getCode(),
                    'trace' => $data['exception']->getTraceAsString(),
                ];
            }

            $statusCode = ($statusCode === Response::HTTP_OK)
                ? Response::HTTP_INTERNAL_SERVER_ERROR
                : $statusCode;
        }

        if (isset($data['success']) && $data['success'] === false) {
            $responseStructure['message'] = $responseStructure['message'] ?? __('messages.failed');
            $responseStructure['error_code'] = !empty($data['error_code']) ? $data['error_code'] : 'K-0';
        }

        return ["content" => $responseStructure, "statusCode" => $statusCode, "headers" => $headers];
    }

    protected function apiResponse($data = [], int $statusCode = Response::HTTP_OK, array $headers = []): JsonResponse
    {
        $result = $this->parseGivenData($data, $statusCode, $headers);

        return response()->json(
            $result['content'],
            $result['statusCode'],
            $result['headers']
        );
    }

    protected function respondWithResourceCollection(ResourceCollection $resourceCollection, $message = null, int $statusCode = Response::HTTP_OK, array $headers = []): JsonResponse
    {
        return $this->apiResponse(
            [
                'success' => true,
                'result' => $resourceCollection->response()->getData()
            ],
            $statusCode,
            $headers
        );
    }

    protected function respondSuccess($data): JsonResponse
    {
        $data['message'] = $data['message'] ?? __('messages.success');
        return $this->apiResponse($data, Response::HTTP_OK);
    }

    protected function respondCreated($data): JsonResponse
    {
        $data['message'] = $data['message'] ?? __('messages.successfully_created');
        return $this->apiResponse($data, Response::HTTP_CREATED);
    }

    protected function respondNoContent($message): JsonResponse
    {
        return $this->apiResponse(
            ['success' => false, 'message' => $message ?? __('messages.no_content_found')],
            Response::HTTP_NO_CONTENT
        );
    }

    protected function respondUnAuthorized($message = 'Unauthorized'): JsonResponse
    {
        return $this->respondError($message, Response::HTTP_UNAUTHORIZED);
    }

    protected function respondError($message, int $statusCode = Response::HTTP_BAD_REQUEST, null|Exception|Error $exception = null, int $error_code = 1): JsonResponse
    {
        return $this->apiResponse(
            [
                'success' => false,
                'message' => $message ?? __('messages.something_went_wrong'),
                'exception' => $exception,
                'error_code' => $error_code
            ],
            $statusCode
        );
    }

    protected function respondForbidden($message = 'Forbidden'): JsonResponse
    {
        return $this->respondError($message, Response::HTTP_FORBIDDEN);
    }

    protected function respondNotFound($message = 'Not Found'): JsonResponse
    {
        return $this->respondError($message, Response::HTTP_NOT_FOUND);
    }

    protected function respondInternalError($message = 'Internal Error'): JsonResponse
    {
        return $this->respondError($message, Response::HTTP_INTERNAL_SERVER_ERROR);
    }

    protected function respondValidationErrors(ValidationException $exception): JsonResponse
    {
        return $this->apiResponse(
            [
                'success' => false,
                'message' => $exception->getMessage(),
                'errors' => $exception->errors()
            ],
            Response::HTTP_UNPROCESSABLE_ENTITY
        );
    }
}
