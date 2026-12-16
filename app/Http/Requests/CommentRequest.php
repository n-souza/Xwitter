<?php

namespace App\Http\Requests;

use App\DTOs\CommentDto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            parentId: $this->validated('parent_id') ? (int) $this->validated('parent_id') : null,
        );
    }

    public function rules(): array
    {
        $post = $this->route('post');

        return [
            'body' => ['required', 'string', 'max:280'],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('comments', 'id')->where('post_id', $post->id),
            ],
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
