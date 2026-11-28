# pixelize/cpf-cnpj-rule

Validador de CPF e CNPJ para PHP, sem dependências e agnóstico de framework, com regras prontas para Laravel.

Suporta o **CNPJ alfanumérico** (vigente desde julho de 2026, IN RFB 2.229/2024): as 12 primeiras posições podem conter letras `A-Z` e os 2 dígitos verificadores continuam numéricos.

## Instalação

```bash
composer require pixelize/cpf-cnpj-rule
```

Requer PHP 8.1+. A integração com Laravel (10, 11, 12 e 13) é opcional.

## Uso (PHP puro)

```php
use Pixelize\CpfCnpj\Document;

Document::cpf('529.982.247-25');      // true
Document::cpf('52998224725');         // true
Document::cpf('111.111.111-11');      // false

Document::cnpj('11.222.333/0001-81'); // true
Document::cnpj('12.ABC.345/01DE-35'); // true (alfanumérico)
Document::cnpj('12abc34501de35');     // true (minúsculas são normalizadas)

Document::cpfOrCnpj($value);          // true se for CPF ou CNPJ válido
```

### Regras de entrada

- São removidos apenas `.`, `-`, `/` e espaços. Qualquer outro caractere invalida o documento (`'a52998224725'` → `false`).
- Sequências repetidas (`000.000.000-00`, `AAAAAAAAAAAAAA`) são rejeitadas.
- **CPF** aceita `string`, `int` e `float`. Atenção: um CPF passado como número perde os zeros à esquerda e será rejeitado; prefira `string`.
- **CNPJ** aceita somente `string`.
- Os métodos nunca lançam exceção: qualquer outro tipo (`null`, `array`, …) retorna `false`.

## Uso no Laravel

O service provider é registrado automaticamente (package auto-discovery).

### Regras em string

```php
$request->validate([
    'cpf'       => ['required', 'cpf'],
    'cnpj'      => ['required', 'cnpj'],
    'documento' => ['required', 'cpf_cnpj'],
]);
```

### Regras em objeto

```php
use Pixelize\CpfCnpj\Laravel\Cnpj;
use Pixelize\CpfCnpj\Laravel\Cpf;
use Pixelize\CpfCnpj\Laravel\CpfOrCnpj;

$request->validate([
    'cpf'       => ['required', new Cpf],
    'cnpj'      => ['required', new Cnpj],
    'documento' => ['required', new CpfOrCnpj],
]);
```

### Mensagens

O pacote traz traduções para `en`, `pt_BR` e `es`, escolhidas pelo `app()->getLocale()`. Outros idiomas usam o `fallback_locale` da aplicação (ou `en`).

Para sobrescrever, defina as chaves `cpf`, `cnpj` e `cpf_cnpj` em `lang/{locale}/validation.php` da aplicação (têm prioridade) ou publique em `lang/vendor/cpf-cnpj/{locale}/validation.php`:

```php
'cpf'      => 'O campo :attribute não é um CPF válido.',
'cnpj'     => 'O campo :attribute não é um CNPJ válido.',
'cpf_cnpj' => 'O campo :attribute não é um CPF ou CNPJ válido.',
```

## Algoritmo

- **CPF**: módulo 11 com pesos `10..2` (1º DV) e `11..2` (2º DV); dígito = `((10 × soma) % 11) % 10`.
- **CNPJ**: módulo 11 com pesos `5,4,3,2,9,8,7,6,5,4,3,2` (1º DV) e `6,5,4,3,2,9,8,7,6,5,4,3,2` (2º DV); valor de cada caractere = `ord(c) - 48` (`0-9` → 0-9, `A` → 17, …, `Z` → 42); dígito = `0` se resto < 2, senão `11 - resto`.

Referência: [Receita Federal: CNPJ alfanumérico](https://www.gov.br/receitafederal/pt-br/centrais-de-conteudo/publicacoes/documentos-tecnicos/cnpj).

## Testes

```bash
composer test
```

## Licença

MIT. Veja [LICENSE](LICENSE).
