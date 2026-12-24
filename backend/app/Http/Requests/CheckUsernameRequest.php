<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckUsernameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'username' => ['bail', 'required', 'string', 'regex:/\A[A-Za-z0-9_]{2,50}\z/'],
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => 'Заполните все обязательные поля',
            'username' => 'Username должен содержать от 2 до 50 символов. Используйте латинские буквы, цифры и нижнее подчеркивание',
        ];
    }
}
