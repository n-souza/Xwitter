<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenance
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! file_exists(storage_path('framework/maintenance.flag'))) {
            return $next($request);
        }

        if ($request->routeIs('login', 'login.store')) {
            return $next($request);
        }

        if ($request->session()->get('role') === 'admin') {
            return $next($request);
        }

        return response()->view('maintenance', [], 503);
    }
}
