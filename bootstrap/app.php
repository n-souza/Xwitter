<?php

use App\Http\Middleware\CheckAccountStatus;
use App\Http\Middleware\CheckAuthentication;
use App\Http\Middleware\CheckMaintenance;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\LogRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->prepend(LogRequests::class);
        $middleware->appendToGroup('web', CheckMaintenance::class);
        $middleware->alias([
            'auth.check' => CheckAuthentication::class,
            'check.role' => CheckRole::class,
            'account.status' => CheckAccountStatus::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
        $exceptions->report(function (Throwable $e): void {
            if ($e instanceof \RuntimeException) {
                logger()->info('runtime_error_reportado', ['mensagem' => $e->getMessage()]);
            }
        });
    })->create();
