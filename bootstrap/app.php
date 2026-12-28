
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // Role-based access control middleware
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);

        // Exclude SSLCOMMERZ payment callbacks from CSRF verification
        $middleware->validateCsrfTokens(except: [
            'funds/success',
            'funds/fail',
            'funds/cancel',
            'funds/ipn',
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
