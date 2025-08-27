<?php

namespace App\Exceptions;

use App\Helpers\ResponseHelper;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;
use Throwable;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Facades\JWTAuth;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        AuthenticationException::class,
        AuthorizationException::class,
        ValidationException::class,
        NotFoundHttpException::class,
        MethodNotAllowedHttpException::class,
    ];

    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            Log::error('Exception: ' . $e->getMessage(), ['exception' => $e]);
        });
    }

    public function render($request, Throwable $e)
    {
        $request->headers->set('Content-Type', 'application/json');
        if ($request->is('api/*')) {
            return $this->handleApiException($e);
        }

        return parent::render($request, $e);
    }

    protected function handleApiException(Throwable $e)
    {
        if ($e instanceof AuthenticationException) {
            try {
                $token = JWTAuth::parseToken();
                $token->authenticate();
            } catch (TokenExpiredException $e) {
                return ResponseHelper::error(
                    'The token has expired. Please request a new token.',
                    Response::HTTP_NOT_FOUND,
                );
            } catch (JWTException $e) {
                return ResponseHelper::error(
                    'You are not logged in. Please log in again.',
                    Response::HTTP_UNAUTHORIZED,
                );
            }
        }

        if ($e instanceof NotFoundHttpException) {
            return ResponseHelper::error(
                'The requested resource does not exist in the system.',
                Response::HTTP_NOT_FOUND,
            );
        }

        if ($e instanceof \InvalidArgumentException) {
            return ResponseHelper::error(
                $e->getMessage(),
                Response::HTTP_UNPROCESSABLE_ENTITY
            );
        }

        if ($e instanceof QueryException) {
            Log::error('Database Error: ' . $e->getMessage(), ['exception' => $e]);
            return ResponseHelper::error(
                'Database error occurred',
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }

        if ($e instanceof HttpException) {
            return ResponseHelper::error(
                $e->getMessage() ?: 'HTTP error',
                $e->getStatusCode()
            );
        }

        if ($e instanceof MethodNotAllowedHttpException) {
            return ResponseHelper::error(
                'The API access method is not correct.',
                Response::HTTP_METHOD_NOT_ALLOWED,
            );
        }

        if ($e instanceof AuthorizationException) {
            return ResponseHelper::error(
                'You do not have permission to access this resource.',
                Response::HTTP_FORBIDDEN
            );
        }

        if ($e instanceof ValidationException) {
            return ResponseHelper::error(
                $e->getMessage(),
                Response::HTTP_UNPROCESSABLE_ENTITY
            );
        }

        Log::error('Unhandled Exception: ' . $e->getMessage(), ['exception' => $e]);
        return ResponseHelper::error(
            'An error occurred. Please contact the system administrator.',
            Response::HTTP_INTERNAL_SERVER_ERROR
        );
    }
}
