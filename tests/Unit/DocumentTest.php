<?php

use Pixelize\CpfCnpj\Document;

it('accepts valid CPFs', function (mixed $cpf) {
    expect(Document::cpf($cpf))->toBeTrue();
})->with([
    'formatted' => '529.982.247-25',
    'digits only' => '52998224725',
    'with spaces' => ' 529 982 247 25 ',
    'int (legacy parity)' => 52998224725,
    'float (legacy parity)' => 52998224725.0,
    'dv zero' => '000.000.001-91',
]);

it('rejects invalid CPFs', function (mixed $cpf) {
    expect(Document::cpf($cpf))->toBeFalse();
})->with([
    'wrong dv1' => '529.982.247-15',
    'wrong dv2' => '529.982.247-24',
    'repeated digits' => '111.111.111-11',
    'all zeros' => '00000000000',
    'too short' => '5299822472',
    'too long' => '529982247250',
    'letters' => 'a52998224725',
    'other separators' => '529,982,247,25',
    'empty' => '',
    'null' => null,
    'array' => [['52998224725']],
    'int losing leading zero' => 191,
]);

it('accepts valid CNPJs', function (string $cnpj) {
    expect(Document::cnpj($cnpj))->toBeTrue();
})->with([
    'numeric formatted' => '11.222.333/0001-81',
    'numeric digits only' => '11222333000181',
    'alphanumeric formatted' => '12.ABC.345/01DE-35',
    'alphanumeric lowercase' => '12abc34501de35',
]);

it('rejects invalid CNPJs', function (mixed $cnpj) {
    expect(Document::cnpj($cnpj))->toBeFalse();
})->with([
    'wrong dv1' => '11.222.333/0001-71',
    'wrong dv2' => '11.222.333/0001-82',
    'alphanumeric wrong dv' => '12.ABC.345/01DE-36',
    'letter in dv' => '12.ABC.345/01DE-3A',
    'repeated digits' => '00000000000000',
    'repeated letters' => 'AAAAAAAAAAAAAA',
    'too short' => '1122233300018',
    'special chars' => '12.AB#.345/01DE-35',
    'int (string only)' => 11222333000181,
    'null' => null,
]);

it('validates CPF or CNPJ', function (mixed $value, bool $expected) {
    expect(Document::cpfOrCnpj($value))->toBe($expected);
})->with([
    ['529.982.247-25', true],
    ['11.222.333/0001-81', true],
    ['12.ABC.345/01DE-35', true],
    ['123', false],
    ['529.982.247-24', false],
]);
