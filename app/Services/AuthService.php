<?php

namespace App\Services;

use App\DTOs\LoginDto;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function __construct(private UserRepositoryInterface $userRepository) {}

    public function authenticate(LoginDto $dto): bool
    {
        $user = $this->userRepository->findByEmail($dto->email);

        if (! $user) {
            return false;
        }

        if (! Hash::check($dto->password, $user->password)) {
            return false;
        }

        if (! $user->active) {
            return false;
        }

        session()->put('usuario', $user->email);
        session()->put('user_id', $user->id);
        session()->put('role', $user->role->value);

        Auth::login($user);

        return true;
    }
}
