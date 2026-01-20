<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Auth\AuthenticationException;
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

    protected function unauthenticated($request, AuthenticationException $exception)
    {
        return redirect()->guest(route('login'));
    }

    public function render($request, Throwable $exception)
    {
        $response = parent::render($request, $exception);
        if (!app()->hasDebugModeEnabled() && $response->getStatusCode() >= 500) {
            return redirect()->route('support.page');
        }
        return $response;
        // if ($this->isHttpException($exception) && $exception->getStatusCode() == 500) {
        //     return redirect()->route('support.page');
        // }
        // if ($exception instanceof \Error || $exception instanceof \Exception) {
        //     return back();
        // }
        // return parent::render($request, $exception);
    }
}
