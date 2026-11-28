<?php

namespace Pixelize\CpfCnpj;

final class Document
{
    public static function cpf(mixed $value): bool
    {
        // Parity with legacy CpfRule: numeric input accepted (leading zeros are lost, so those fail).
        $cpf = self::clean(is_int($value) || is_float($value) ? (string) $value : $value);

        if (! preg_match('/^\d{11}$/', $cpf) || preg_match('/^(\d)\1{10}$/', $cpf)) {
            return false;
        }

        for ($t = 9; $t < 11; $t++) {
            $sum = 0;
            for ($i = 0; $i < $t; $i++) {
                $sum += (int) $cpf[$i] * ($t + 1 - $i);
            }
            if ((int) $cpf[$t] !== ((10 * $sum) % 11) % 10) {
                return false;
            }
        }

        return true;
    }

    /** Accepts numeric and alphanumeric CNPJ (Receita Federal, Jul/2026). */
    public static function cnpj(mixed $value): bool
    {
        $cnpj = self::clean($value);

        if (! preg_match('/^[A-Z\d]{12}\d{2}$/', $cnpj) || preg_match('/^(.)\1{13}$/', $cnpj)) {
            return false;
        }

        foreach ([12, 13] as $len) {
            $sum = 0;
            $weight = $len - 7; // 5 for 1st digit, 6 for 2nd
            for ($i = 0; $i < $len; $i++) {
                $sum += (ord($cnpj[$i]) - 48) * $weight;
                $weight = $weight === 2 ? 9 : $weight - 1;
            }
            $rest = $sum % 11;
            if ((int) $cnpj[$len] !== ($rest < 2 ? 0 : 11 - $rest)) {
                return false;
            }
        }

        return true;
    }

    public static function cpfOrCnpj(mixed $value): bool
    {
        return self::cpf($value) || self::cnpj($value);
    }

    /** Strips only formatting chars (. - / space) so junk like "abc" never sneaks through. */
    private static function clean(mixed $value): string
    {
        return is_string($value)
            ? strtoupper(preg_replace('/[.\-\/\s]/', '', $value))
            : '';
    }
}
