<?php

namespace Pixelize\CpfCnpj\Laravel;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;

class CpfCnpjServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__.'/../../lang', 'cpf-cnpj');

        foreach ([Cpf::class, Cnpj::class, CpfOrCnpj::class] as $rule) {
            $key = DocumentRule::PACKAGE_LANG.$rule::NAME;

            // App lang/*/validation.php keys win; otherwise Laravel uses $key as the
            // fallback message, which the replacer translates in the current locale.
            Validator::extend($rule::NAME, fn ($attribute, $value) => $rule::passes($value), $key);
            Validator::replacer($rule::NAME, fn ($message, $attribute, $r, $p, $validator) => $message === $key
                ? trans($key, ['attribute' => $validator->getDisplayableAttribute($attribute)])
                : $message);
        }
    }
}
