<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Http\Middleware\HandleCors;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        apiPrefix: 'api/v1',
    )
    ->withMiddleware(function (Middleware $middleware): void {
    $middleware->prepend(HandleCors::class);


        // لا توجد صفحة login في الـ API، فلا نحوّل المستخدم إليها
        $middleware->redirectGuestsTo(fn () => null);

        $middleware->alias([
            'check.client' => \App\Http\Middleware\CheckClient::class,
            'check.freelancer'=> \App\Http\Middleware\CheckFreelancer::class
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // روابط الـ API ترجع JSON دائمًا، حتى بدون Accept header
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson()
        );
    })->create();
