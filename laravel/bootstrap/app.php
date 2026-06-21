<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        
        // Registrasi alias middleware aplikasi
        $middleware->alias([
            'check.first.login' => \App\Http\Middleware\CheckFirstLogin::class,
            'admin.verified'    => \App\Http\Middleware\AdminVerified::class, // <-- Tambahan untuk OTP Admin
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();