<?php

namespace Pixelize\CpfCnpj\Laravel;

use Pixelize\CpfCnpj\Document;

class Cnpj extends DocumentRule
{
    public const NAME = 'cnpj';

    public static function passes(mixed $value): bool
    {
        return Document::cnpj($value);
    }
}
