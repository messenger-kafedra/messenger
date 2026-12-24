<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use libphonenumber\NumberParseException;
use libphonenumber\PhoneNumberFormat;
use libphonenumber\PhoneNumberUtil;
use libphonenumber\ValidationResult;

class InternationalPhone implements ValidationRule
{
    public static function normalize(string $value): string
    {
        return str_replace([' ', '(', ')', '-'], '', $value);
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (is_string($value) && preg_match('/\A\+[1-9][0-9]{1,14}\z/', $value)) {
            $util = PhoneNumberUtil::getInstance();

            try {
                $number = $util->parse($value, null);

                if ($util->isPossibleNumberWithReason($number) === ValidationResult::IS_POSSIBLE
                    && $util->format($number, PhoneNumberFormat::E164) === $value) {
                    return;
                }
            } catch (NumberParseException) {
                // Invalid country code or number.
            }
        }

        $fail('Введите корректный номер телефона');
    }
}
