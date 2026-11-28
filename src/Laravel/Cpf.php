<?php

namespace Pixelize\CpfCnpj\Laravel;

use Pixelize\CpfCnpj\Document;

class Cpf extends DocumentRule
{
    public const NAME = 'cpf';

    public const MESSAGE = 'The :attribute must be a valid CPF.';

    public static function passes(mixed $value): bool
    {
        return Document::cpf($value);
    }
}
