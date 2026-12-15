<?php

namespace App\Http\Requests;

use App\DTOs\CommentDto;
use Illuminate\Foundation\Http\FormRequest;

class CommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function toDto(): CommentDto
    {
        return new CommentDto(
            body: $this->validated('body'),
        );
    }

    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'max:280'],
        ];
    }

    public function messages(): array
    {
        return [
            'body.required' => 'Escreva um comentario.',
            'body.max' => 'O comentario pode ter no maximo 280 caracteres.',
        ];
    }
}
