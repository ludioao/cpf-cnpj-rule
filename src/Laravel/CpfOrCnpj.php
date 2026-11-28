<?php

namespace Pixelize\CpfCnpj\Laravel;

use Pixelize\CpfCnpj\Document;

class CpfOrCnpj extends DocumentRule
{
    public const NAME = 'cpf_cnpj';

    public const MESSAGE = 'The :attribute must be a valid CPF or CNPJ.';

    public static function passes(mixed $value): bool
    {
        return Document::cpfOrCnpj($value);
    }
}
