<?php

namespace App\Http\Requests;

use App\DTOs\CreatePostDto;
use Illuminate\Foundation\Http\FormRequest;

class CreatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function toDto(): CreatePostDto
    {
        return new CreatePostDto(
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
            'body.required' => 'Escreva o conteudo do post.',
            'body.max' => 'O post deve ter no maximo 280 caracteres.',
        ];
    }
}
