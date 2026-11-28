<?php

namespace Pixelize\CpfCnpj\Laravel;

use Pixelize\CpfCnpj\Document;

class Cnpj extends DocumentRule
{
    public const NAME = 'cnpj';

    public const MESSAGE = 'The :attribute must be a valid CNPJ.';

    public static function passes(mixed $value): bool
    {
        return Document::cnpj($value);
    }
}
