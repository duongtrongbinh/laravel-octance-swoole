<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        // then: function () {
        //     Route::prefix('api/client')
        //         ->name('client.')
        //         ->group(base_path('routes/client.php'));
        // }
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // $middleware->use([
        //     SetValidationLanguage::class,
        //     HandleCors::class
        // ]);

        // $middleware->appendToGroup('authorization', [
        //     Authorization::class
        // ]);
        // $middleware->appendToGroup('verify.hmac', [
        //     VerifyHmacToken::class
        // ]);
        // $middleware->appendToGroup('detect.guard', [
        //     DetectGuard::class
        // ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Throwable $e, $request) {
            return app(Handler::class)->render($request, $e);
        });
    })->create();
