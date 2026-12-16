<?php

namespace App\DTOs;

final readonly class CommentDto
{
    public function __construct(
        public string $body,
        public ?int $parentId = null,
    ) {}
}
