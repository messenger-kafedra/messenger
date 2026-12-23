<?php

namespace App\Rules;

use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class UniqueUsername implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (User::byUsername($value)->exists()) {
            $fail('Это имя пользователя уже занято. Выберите другое');
        }
    }
}
