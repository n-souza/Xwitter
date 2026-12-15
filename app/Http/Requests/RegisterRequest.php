<?php

namespace App\Http\Requests;

use App\DTOs\RegisterDto;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function toDto(): RegisterDto
    {
        return new RegisterDto(
            name: $this->validated('name'),
            email: $this->validated('email'),
            password: $this->validated('password'),
        );
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Informe seu nome',
            'email.required' => 'Informe o email',
            'email.email' => 'E-mail invalido',
            'email.unique' => 'Ja existe uma conta com este e-mail',
            'password.required' => 'Informe a senha',
            'password.min' => 'A senha deve ter no minimo 8 caracteres',
            'password.confirmed' => 'As senhas nao conferem',
        ];
    }
}
