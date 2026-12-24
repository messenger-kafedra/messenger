<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->status === 'active';
    }

    public function rules(): array
    {
        return [
            'first_name' => [
                'sometimes', 'required', 'string', 'max:50',
                'regex:/\A[\p{Latin}\p{Cyrillic}]+(?:[ \x27-][\p{Latin}\p{Cyrillic}]+)*\z/u',
            ],
            'username' => ['sometimes', 'required', 'string', 'regex:/\A[a-zA-Z0-9_]{2,50}\z/'],
            'bio' => ['sometimes', 'nullable', 'string', 'max:255'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (! $this->hasAny(['first_name', 'username', 'bio'])) {
                    $validator->errors()->add('profile', 'Укажите хотя бы одно поле профиля.');
                }
            },
        ];
    }
}
