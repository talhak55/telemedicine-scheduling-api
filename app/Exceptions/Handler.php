<?php

namespace App\Exceptions;

use App\Trait\APIResponse;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Response;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Validation\ValidationException;
use JetBrains\PhpStorm\NoReturn;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    use APIResponse;

    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    #[NoReturn]
    public function report(Exception|Throwable|HttpException $e): void
    {
        $ignoreable_exception_messages = [
            'Unauthenticated or Token Expired, Please Login',
            'The resource owner or authorization server denied the request.',
        ];

        if (app()->bound('sentry') && $this->shouldReport($e)) {
            if (!in_array($e->getMessage(), $ignoreable_exception_messages)) {
                app('sentry')->captureException($e);
            }
        }

        parent::report($e);
    }

    #[NoReturn]
    public function render($request, Exception|Throwable|HttpException $e): Response|\Illuminate\Http\JsonResponse|\Symfony\Component\HttpFoundation\Response
    {
        return $this->handleException($request, $e);
    }

    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function handleException($request, $exception): \Illuminate\Http\Response|\Illuminate\Http\JsonResponse|\Symfony\Component\HttpFoundation\Response
    {
        if ($request->expectsJson()) {

            if ($exception instanceof PostTooLargeException) {
                return $this->apiResponse(
                    [
                        'success' => false,
                        'message' => __('messages.file_too_large', ['size' => ini_get("upload_max_filesize") . "B"])
                    ],
                    Response::HTTP_BAD_REQUEST
                );
            }

            if ($exception instanceof ThrottleRequestsException || $exception instanceof TooManyRequestsHttpException) {
                return $this->apiResponse(
                    [
                        'success' => false,
                        'message' => __('messages.too_many_requests')
                    ],
                    Response::HTTP_TOO_MANY_REQUESTS
                );
            }

            if ($exception instanceof ModelNotFoundException) {
                return $this->apiResponse(
                    [
                        'success' => false,
                        'message' => __('messages.not_found'),
                        'alerts' => [['type' => 'error', 'message' => __('messages.something_went_wrong')]]
                    ],
                    Response::HTTP_NOT_FOUND
                );
            }

            if ($exception instanceof ValidationException) {
                $errors = $exception->errors();
                $alerts = [];

                foreach ($errors as $field => $errorMessages) {
                    foreach ($errorMessages as $errorMessage) {
                        $alerts[] = [
                            "type" => "error",
                            "message" => $errorMessage
                        ];
                    }
                }

                return $this->apiResponse(
                    [
                        'success' => false,
                        'message' => __('validation.validation_exception_message'),
                        'errors' => $exception->errors(),
                        'error_code' => 'validation_exception',
                        'alerts'=> $alerts
                    ],
                    Response::HTTP_UNPROCESSABLE_ENTITY
                );
            }

            if ($exception instanceof QueryException) {
                return $this->apiResponse(
                    [
                        'success' => false,
                        'message' => __('messages.query_error'),
                        'exception' => $exception,
                    ],
                    Response::HTTP_INTERNAL_SERVER_ERROR
                );
            }

            if ($exception instanceof HttpResponseException) {
                return $this->apiResponse(
                    [
                        'success' => false,
                        'message' => __('messages.internal_error'),
                        'exception'  => $exception
                    ],
                    Response::HTTP_INTERNAL_SERVER_ERROR
                );
            }

            if ($exception instanceof \Error) {
                return $this->respondError(__('messages.internal_error'), Response::HTTP_INTERNAL_SERVER_ERROR, $exception);
            }
        }

        if ($exception instanceof NotFoundHttpException) {
            return $this->apiResponse(
                [
                    'success' => false,
                    'message' => __('messages.not_found'),
                ],
                Response::HTTP_NOT_FOUND
            );
        }

        return $this->apiResponse(
            [
                'success' => false,
                'message' => __('messages.internal_error'),
            ],
            Response::HTTP_INTERNAL_SERVER_ERROR
        );
    }
}
