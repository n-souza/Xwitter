<?php

namespace App\Http\Middleware;

use App\Repositories\Contracts\UserRepositoryInterface;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAccountStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function __construct(private UserRepositoryInterface $userRepository) {}

    public function handle(Request $request, Closure $next): Response
    {
        $userId = $request->session()->get('user_id');

        if (! $userId) {
            return $next($request);
        }

        $user = $this->userRepository->findById($userId);

        if (! $user || ! $user->active) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('erro', 'Sua conta não está mais ativa');
        }

        return $next($request);
    }
}
