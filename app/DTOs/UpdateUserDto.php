<?php

namespace App\DTOs;

use App\Enums\UserRole;

final readonly class UpdateUserDto
{
    public function __construct(
        public string $name,
        public string $email,
        public UserRole $role,
        public ?string $password = null,
    ) {}
}
