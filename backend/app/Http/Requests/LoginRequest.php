<?php

namespace App\Http\Requests;

use App\Rules\InternationalPhone;
use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function validationData(): array
    {
        $data = parent::validationData();
        if (is_string($data['login'] ?? null) && str_starts_with($data['login'], '+')) {
            $data['login'] = InternationalPhone::normalize($data['login']);
        }

        return $data;
    }

    public function rules(): array
    {
        $phone = is_string($this->input('login')) && str_starts_with($this->input('login'), '+');

        return [
            'login' => ['bail', 'required', 'string', $phone ? new InternationalPhone() : 'regex:/\A[a-zA-Z0-9_]{2,50}\z/'],
            'password' => ['bail', 'required', 'string', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Заполните все обязательные поля',
            'login' => 'Проверьте формат логина',
            'password' => 'Проверьте формат пароля',
        ];
    }
}
