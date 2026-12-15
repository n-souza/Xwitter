<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'token' => ['required', 'string'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'token.required' => 'Link invalido. Solicite um novo link',
            'email.required' => 'Informe o email',
            'email.email' => 'E-mail invalido',
            'password.required' => 'Informe a senha',
            'password.min' => 'A senha deve ter no minimo 8 caracteres',
            'password.confirmed' => 'As senhas nao conferem',
        ];
    }
}
