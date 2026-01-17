<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureIsAdmin::class,
        ]);

        // ────────────────────────────────────────────────
        // Optional: If you want to create a full 'admin' group
        // (recommended if you plan to add more admin-specific middleware later)
        // 
        // $middleware->group('admin', [
        //     'auth:admin',
        //     'admin',           // ← your EnsureIsAdmin middleware
        //     // 'verified',     // example: if you want email verification too
        // ]);
        // ────────────────────────────────────────────────
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
