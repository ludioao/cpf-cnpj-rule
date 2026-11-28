<?php

namespace Pixelize\CpfCnpj\Laravel;

use Pixelize\CpfCnpj\Document;

class Cpf extends DocumentRule
{
    public const NAME = 'cpf';

    public static function passes(mixed $value): bool
    {
        return Document::cpf($value);
    }
}
