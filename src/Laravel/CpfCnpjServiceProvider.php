<?php

namespace Pixelize\CpfCnpj\Laravel;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;

class CpfCnpjServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        foreach ([Cpf::class, Cnpj::class, CpfOrCnpj::class] as $rule) {
            // 3rd arg is a fallback; lang/*/validation.php "cpf"/"cnpj"/"cpf_cnpj" keys win.
            Validator::extend($rule::NAME, fn ($attribute, $value) => $rule::passes($value), $rule::MESSAGE);
        }
    }
}
