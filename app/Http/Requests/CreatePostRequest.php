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
            image: $this->file('image'),
        );
    }

    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'max:280'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'body.required' => 'Escreva o conteudo do post.',
            'body.max' => 'O post deve ter no maximo 280 caracteres.',
            'image.image' => 'O arquivo deve ser uma imagem.',
            'image.mimes' => 'Use uma imagem JPG, PNG ou WebP.',
            'image.max' => 'A imagem é grande demais, máximo é 2MB',
        ];
    }
}
