<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['bail', 'required', 'string', 'max:100'],

            'phone' => [
                'bail',
                'required',
                'string',
                'regex:/\A\+[1-9][0-9]{7,14}\z/',
                'unique:users,phone',
            ],

            'username' => [
                'bail',
                'required',
                'string',
                'min:3',
                'max:30',
                'regex:/\A[a-zA-Z0-9_]+\z/',
                'unique:users,username',
            ],

            'password' => ['bail', 'required', 'string', 'min:8'],

            'confirm' => ['bail', 'required', 'string', 'same:password'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Заполните все обязательные поля.',

            'name.string' => 'Имя должно быть строкой.',
            'name.max' => 'Имя не должно превышать 100 символов.',

            'phone.string' => 'Некорректный формат номера телефона.',
            'phone.regex' => 'Проверьте формат номера. Пример: +79991234567.',
            'phone.unique' => 'Этот номер уже используется в другом аккаунте.',

            'username.string' => 'Некорректный формат username.',
            'username.min' => 'Username должен содержать от 3 до 30 символов.',
            'username.max' => 'Username должен содержать от 3 до 30 символов.',
            'username.regex' => 'Используйте латинские буквы, цифры и нижнее подчеркивание.',
            'username.unique' => 'Это имя пользователя уже занято. Выберите другое.',

            'password.string' => 'Пароль не соответствует требованиям безопасности.',
            'password.min' => 'Пароль не соответствует требованиям безопасности.',

            'confirm.string' => 'Некорректное подтверждение пароля.',
            'confirm.same' => 'Пароли не совпадают.',
        ];
    }
}
