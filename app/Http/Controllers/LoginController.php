<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function show(): View
    {
        return view('login');
    }

    public function store(LoginRequest $request, AuthService $authService)
    {
        if (! $authService->authenticate($request->toDto())) {
            return back()->with('erro', 'E-mail ou senha inválidos');
        }

        $request->session()->regenerate();

        return redirect()->route('painel');
    }

    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
