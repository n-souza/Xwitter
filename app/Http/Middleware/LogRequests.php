<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogRequests
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->attributes->set('started_at', microtime(true));

        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        $inicio = (float) $request->attributes->get('started_at', microtime(true));
        Log::info('requisicao', [
            'metodo' => $request->method(),
            'rota' => $request->path(),
            'status' => $response->getStatusCode(),
            'ms' => round((microtime(true) - $inicio) * 1000, 2),
            'usuario' => Auth::hasUser() ? Auth::user()->email : null,
        ]);
    }
}
