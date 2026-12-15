<?php

namespace App\Repositories\Contracts;

use App\DTOs\RegisterDto;
use App\Models\User;

interface UserRepositoryInterface
{
    public function findByEmail(string $email): ?User;

    public function findById(int $id): ?User;

    public function create(RegisterDto $dto): User;
}
