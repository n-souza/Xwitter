<?php

namespace App\DTOs;

final readonly class CreatePostDto
{
    public function __construct(
        public string $body,
    ) {}
}
