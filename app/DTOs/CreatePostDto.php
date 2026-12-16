<?php

namespace App\DTOs;

use Illuminate\Http\UploadedFile;

final readonly class CreatePostDto
{
    public function __construct(
        public string $body,
        public ?UploadedFile $image = null,
    ) {}
}
