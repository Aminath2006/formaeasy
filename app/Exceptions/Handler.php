<?php

namespace App\Exceptions;

use Exception;
use GuzzleHttp\Exception\ServerException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Exceptions\UnauthorizedException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\ServiceUnavailableHttpException;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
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
            //
        });
    }

    public function render($request, Exception|Throwable $exception)
{

    if ($exception instanceof UnauthorizedException) {
        return response()->view('dashboard.errors.403', [], 403);
    }
    if ($exception instanceof NotFoundHttpException) {
        return response()->view('dashboard.errors.404', [], 404);
    }
    if ($exception instanceof ServerException) {
        return response()->view('dashboard.errors.500', [], 500);
    }
    if ($exception instanceof TokenMismatchException) {
        return response()->view('dashboard.errors.419', [], 419);
    }

    if ($exception instanceof TooManyRequestsHttpException) {  // Pour les trop nombreuses requêtes
        return response()->view('dashboard.errors.429', [], 429);
    }
    if ($exception instanceof ServiceUnavailableHttpException) {  // Pour service indisponible
        return response()->view('dashboard.errors.503', [], 503);
    }
    return parent::render($request, $exception);
}
}
