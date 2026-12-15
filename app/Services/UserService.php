<?php

namespace App\Services;

use App\DTOs\UpdateUserDto;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;

class UserService
{
    public function __construct(private UserRepositoryInterface $userRepository) {}

    public function toggleActive(User $user): void
    {
        $this->userRepository->toggleActive($user);
    }

    public function update(User $user, UpdateUserDto $dto): User
    {
        return $this->userRepository->update($user, $dto);
    }
}
