<?php

namespace Pixelize\CpfCnpj\Laravel;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

abstract class DocumentRule implements ValidationRule
{
    /** Validator::extend name, also the lang key (validation.<name>). */
    public const NAME = '';

    public const MESSAGE = '';

    abstract public static function passes(mixed $value): bool;

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! static::passes($value)) {
            $key = 'validation.'.static::NAME;
            $fail(trans()->has($key) ? $key : static::MESSAGE)->translate();
        }
    }
}
