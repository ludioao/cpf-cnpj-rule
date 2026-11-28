<?php

namespace Pixelize\CpfCnpj\Laravel;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

abstract class DocumentRule implements ValidationRule
{
    public const PACKAGE_LANG = 'cpf-cnpj::validation.';

    /** Validator::extend name, also the lang key (validation.<name>). */
    public const NAME = '';

    abstract public static function passes(mixed $value): bool;

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! static::passes($value)) {
            $key = 'validation.'.static::NAME;
            $fail(trans()->has($key) ? $key : self::PACKAGE_LANG.static::NAME)->translate();
        }
    }
}
