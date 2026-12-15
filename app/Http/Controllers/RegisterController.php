<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Services\RegisterService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function show(): View
    {
        return view('register');
    }

    public function store(RegisterRequest $request, RegisterService $registerService): RedirectResponse
    {
        $registerService->register($request->toDto());

        return redirect()->route('login')->with('status', 'Conta criada com sucesso. Entre para continuar.');
    }
}
