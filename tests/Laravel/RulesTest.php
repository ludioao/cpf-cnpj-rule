<?php

use Illuminate\Support\Facades\Validator;
use Pixelize\CpfCnpj\Laravel\Cnpj;
use Pixelize\CpfCnpj\Laravel\Cpf;
use Pixelize\CpfCnpj\Laravel\CpfOrCnpj;

dataset('rules', [
    'cpf' => ['cpf', new Cpf, '529.982.247-25', '529.982.247-24', 'CPF'],
    'cnpj' => ['cnpj', new Cnpj, '12.ABC.345/01DE-35', '12.ABC.345/01DE-36', 'CNPJ'],
    'cpf_cnpj' => ['cpf_cnpj', new CpfOrCnpj, '11.222.333/0001-81', '123', 'CPF or CNPJ'],
]);

it('passes valid values via string and object rules', function (string $name, object $rule, string $valid) {
    expect(Validator::make(['doc' => $valid], ['doc' => $name])->passes())->toBeTrue()
        ->and(Validator::make(['doc' => $valid], ['doc' => [$rule]])->passes())->toBeTrue();
})->with('rules');

it('fails invalid values with the fallback message', function (string $name, object $rule, string $valid, string $invalid, string $label) {
    $expected = "The doc must be a valid {$label}.";

    expect(Validator::make(['doc' => $invalid], ['doc' => $name])->errors()->first('doc'))->toBe($expected)
        ->and(Validator::make(['doc' => $invalid], ['doc' => [$rule]])->errors()->first('doc'))->toBe($expected);
})->with('rules');

it('uses the app translation when defined', function (string $name, object $rule, string $valid, string $invalid) {
    app('translator')->addLines(["validation.{$name}" => 'O campo :attribute é inválido.'], 'en');

    expect(Validator::make(['doc' => $invalid], ['doc' => $name])->errors()->first('doc'))->toBe('O campo doc é inválido.')
        ->and(Validator::make(['doc' => $invalid], ['doc' => [$rule]])->errors()->first('doc'))->toBe('O campo doc é inválido.');
})->with('rules');

it('skips empty optional fields', function (string $name, object $rule) {
    expect(Validator::make(['doc' => null], ['doc' => ['nullable', $name]])->passes())->toBeTrue()
        ->and(Validator::make(['doc' => null], ['doc' => ['nullable', $rule]])->passes())->toBeTrue();
})->with('rules');

it('ships translations for pt_BR, es and falls back to en', function (string $locale, string $expected) {
    app()->setLocale($locale);

    expect(Validator::make(['doc' => '1'], ['doc' => 'cpf'])->errors()->first('doc'))->toBe($expected)
        ->and(Validator::make(['doc' => '1'], ['doc' => [new Cpf]])->errors()->first('doc'))->toBe($expected);
})->with([
    'pt_BR' => ['pt_BR', 'O campo doc não é um CPF válido.'],
    'es' => ['es', 'El campo doc no es un CPF válido.'],
    'unknown locale' => ['fr', 'The doc must be a valid CPF.'],
]);
