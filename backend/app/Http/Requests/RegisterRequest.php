<?php

namespace App\Http\Requests;

use App\Rules\InternationalPhone;
use App\Rules\UniqueUsername;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function validationData(): array
    {
        $data = parent::validationData();

        if (is_string($data['phone'] ?? null)) {
            $data['phone'] = InternationalPhone::normalize($data['phone']);
        }

        return $data;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'bail',
                'required',
                'string',
                'min:1',
                'max:50',
                'regex:/\A[\p{Latin}\p{Cyrillic}]+(?:[ \x27-][\p{Latin}\p{Cyrillic}]+)*\z/u',
            ],

            'phone' => [
                'bail',
                'required',
                'string',
                new InternationalPhone(),
                'unique:users,phone',
            ],

            'username' => [
                'bail',
                'required',
                'string',
                'min:2',
                'max:50',
                'regex:/\A[a-zA-Z0-9_]+\z/',
                new UniqueUsername(),
            ],

            'password' => [
                'bail',
                'required',
                'string',
                'min:15',
                'max:128',
                'regex:/\S/u',
            ],

            'confirm' => [
                'bail',
                'required',
                'string',
                'same:password',
            ],

            'privacy_policy' => [
                'bail',
                'required',
                'accepted',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Заполните все обязательные поля.',

            'name.string' => 'Некорректный формат имени.',
            'name.min' => 'Имя должно содержать от 1 до 50 символов.',
            'name.max' => 'Имя должно содержать от 1 до 50 символов.',
            'name.regex' => 'Имя может содержать только буквы, одиночные пробелы, дефисы и апострофы.',

            'phone.string' => 'Введите корректный номер телефона.',
            'phone.unique' => 'Этот номер телефона уже используется в другом аккаунте.',

            'username.string' => 'Некорректный формат username.',
            'username.min' => 'Username должен содержать от 2 до 50 символов. Используйте латинские буквы, цифры и нижнее подчеркивание',
            'username.max' => 'Username должен содержать от 2 до 50 символов. Используйте латинские буквы, цифры и нижнее подчеркивание',
            'username.regex' => 'Username должен содержать от 2 до 50 символов. Используйте латинские буквы, цифры и нижнее подчеркивание',

            'password.string' => 'Пароль не соответствует требованиям безопасности.',
            'password.min' => 'Пароль не соответствует требованиям безопасности.',
            'password.max' => 'Пароль не соответствует требованиям безопасности.',
            'password.regex' => 'Пароль не может состоять только из пробелов.',

            'confirm.string' => 'Некорректное подтверждение пароля.',
            'confirm.same' => 'Пароли не совпадают.',

            'privacy_policy.accepted' => 'Необходимо согласиться с политикой конфиденциальности.',
        ];
    }
}
