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
        // --- FIXED: Allow IoT device to send data without a token ---
        $middleware->validateCsrfTokens(except: [
            '/store-water-level',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();