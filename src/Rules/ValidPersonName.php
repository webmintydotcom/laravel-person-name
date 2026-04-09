<?php

namespace Webminty\PersonName\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidPersonName implements ValidationRule
{
    public function __construct(
        protected int $minLength = 2,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail(__('person-name::validation.must_be_string'));
            return;
        }

        $value = trim($value);

        if (mb_strlen($value) < $this->minLength) {
            $fail(__('person-name::validation.too_short', ['min' => $this->minLength]));
            return;
        }

        if (! preg_match('/^\p{L}[\p{L}\' \-\.]*\p{L}$/u', $value)) {
            $fail(__('person-name::validation.invalid_characters'));
        }
    }
}
