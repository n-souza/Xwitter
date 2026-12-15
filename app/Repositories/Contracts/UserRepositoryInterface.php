<?php

namespace App\Repositories\Contracts;

use App\DTOs\RegisterDto;
use App\DTOs\UpdateUserDto;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface UserRepositoryInterface
{
    public function findByEmail(string $email): ?User;

    public function findById(int $id): ?User;

    public function create(RegisterDto $dto): User;

    public function all(): Collection;

    public function toggleActive(User $user): void;

    public function update(User $user, UpdateUserDto $dto): User;
}
