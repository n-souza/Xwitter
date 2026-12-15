<?php

namespace App\Services;

use App\DTOs\RegisterDto;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;

class RegisterService
{
    public function __construct(private UserRepositoryInterface $userRepository) {}

    public function register(RegisterDto $dto): User
    {
        return $this->userRepository->create($dto);
    }
}
