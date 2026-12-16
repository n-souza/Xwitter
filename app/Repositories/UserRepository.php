<?php

namespace App\Repositories;

use App\DTOs\RegisterDto;
use App\DTOs\UpdateUserDto;
use App\Enums\UserRole;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class UserRepository implements UserRepositoryInterface
{
    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    public function findById(int $id): ?User
    {
        return User::find($id);
    }

    public function create(RegisterDto $dto): User
    {
        return User::create([
            'name' => $dto->name,
            'email' => $dto->email,
            'password' => $dto->password,
            'role' => UserRole::User->value,
            'active' => true,
        ]);
    }

    public function all(): Collection
    {
        return User::query()->orderBy('name')->get();
    }

    public function toggleActive(User $user): void
    {
        $user->active = ! $user->active;
        $user->save();
    }

    public function update(User $user, UpdateUserDto $dto): User
    {
        $user->name = $dto->name;
        $user->email = $dto->email;
        $user->role = $dto->role;

        if ($dto->password !== null) {
            $user->password = $dto->password;
        }

        $user->save();

        return $user;
    }
}
