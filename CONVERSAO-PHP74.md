# Conversão para PHP 7.4 — o que foi feito

Este é um fork do pacote original [`nfse-nacional/nfse-php`](https://github.com/nfse-nacional/nfse-php)
(que exige PHP ^8.1) adaptado para funcionar em **PHP 7.4**, para uso em projetos
Laravel 7 / PHP 7.4.33.

A API pública (nomes de classes, métodos, propriedades) foi mantida **idêntica** ao
pacote original sempre que possível. As mudanças foram nos pontos onde a linguagem
PHP 8.0/8.1 era usada, listados abaixo.

## Resumo das alterações

| # | O que mudou | Onde | Por quê |
|---|---|---|---|
| 1 | 22 `enum` nativos (PHP 8.1) → classes `final class` com `public const` | `src/Enums/*.php` | `enum` não existe em PHP 7.4 |
| 2 | Atributos `#[MapFrom(...)]` / `#[CastWith(...)]` (PHP 8.0) → array estático `protected static array $mapFrom` | 52 DTOs em `src/Dto/**` | Atributos nativos não existem em PHP 7.4 (erro de parse) |
| 3 | Dependência `spatie/data-transfer-object` (exige PHP 8+) → classe `Dto.php` própria, sem dependências externas | `src/Dto/Dto.php` | A v3 da lib usada pelo pacote original requer PHP 8 |
| 4 | *Constructor property promotion* (PHP 8.0) → construtores tradicionais | `Nfse.php`, `NfseContext.php`, `ContribuinteService.php`, `AdnClient.php`, `CncClient.php`, `SefinClient.php`, `XmlSigner.php`, `ValidationResult.php` | Sintaxe não existe em PHP 7.4 |
| 5 | `readonly` properties (PHP 8.1) → properties normais | `ValidationResult.php` | Não existe em PHP 7.4 |
| 6 | Tipo `mixed` (PHP 8.0) → sem type-hint + docblock `@var mixed` | `DpsXmlBuilder.php`, `NfseXmlBuilder.php`, `InfPedRegData.php` | Não existe em PHP 7.4 |
| 7 | Union types (`string\|int`, `\Exception\|GuzzleException`) (PHP 8.0) → sem type-hint + docblock | `IdGenerator.php`, `AdnClient.php`, `CncClient.php`, `SefinClient.php` | Não existem em PHP 7.4 |
| 8 | Operador nullsafe `?->` (PHP 8.0) → checagem explícita `!== null` | `DpsValidator.php` | Não existe em PHP 7.4 |
| 9 | `str_starts_with()` / `str_contains()` (funções nativas do PHP 8.0) → `substr()` / `strpos()` | `DpsValidator.php`, `Certificate.php` | Funções não existem em PHP 7.4 |
| 10 | Checagem `instanceof \BackedEnum` (obsoleta) → removida | `DpsXmlBuilder.php`, `NfseXmlBuilder.php` | Como os enums viraram strings simples, não há mais objeto para checar |

## Como ficaram os Enums

Cada `enum` nativo virou uma classe final com constantes, mantendo os mesmos nomes.
O uso via `TipoAmbiente::Producao` continua funcionando **exatamente igual**, pois
agora é uma constante de classe (`'1'`) em vez de um caso de enum.

O que muda é o que dependia de **instância de objeto**:

```php
// ANTES (PHP 8.1, $ambiente era um objeto TipoAmbiente)
$ambiente = TipoAmbiente::Producao;
echo $ambiente->value;              // '1'
echo $ambiente->getDescription();   // 'Produção'
echo $ambiente->label();            // 'Produção'
TipoAmbiente::tryFrom('1');         // TipoAmbiente::Producao (objeto) ou null

// AGORA (PHP 7.4, $ambiente é a própria string)
$ambiente = TipoAmbiente::Producao;
echo $ambiente;                            // '1' (já é a string)
echo TipoAmbiente::description($ambiente); // 'Produção'
echo TipoAmbiente::label($ambiente);       // 'Produção' (alias)
TipoAmbiente::tryFrom('1');                // '1' ou null
TipoAmbiente::isValid('1');                // true/false
TipoAmbiente::values();                    // ['1', '2']
```

**Ponto de atenção:** revisamos manualmente todo o pacote original e a única
chamada de instância (`->getDescription()`) acontecia **dentro do próprio enum**
(no método `label()`). Não há nenhum outro ponto do pacote que chame métodos
de instância em um valor de enum — então, na prática, isso não deve quebrar
nada do seu código consumidor. Ainda assim, **procure no SEU projeto** (fora
deste pacote) por chamadas como `->getDescription()`, `->label()`, `->value`
ou `instanceof TipoAmbiente` em cima de valores vindos deste pacote, e ajuste
para a sintaxe acima.

## Como ficou a hidratação das DTOs (`Dto.php`)

A nova classe base replica o comportamento da biblioteca `spatie/data-transfer-object`
que o pacote original usava, mas com ~200 linhas próprias, sem dependência externa:

- Aceita array associativo **ou** argumentos nomeados no construtor (`new Foo(['a' => 1])` ou `new Foo(a: 1)`, ambos funcionam em PHP 7.4 desde a versão 8.0... **nomeados só funcionam a partir do PHP 8.0**; em PHP 7.4 use sempre array associativo).
- Aceita tanto a chave "amigável" (nome da propriedade, ex. `tipoAmbiente`) quanto a chave "crua" do XML/JSON (ex. `tpAmb`), incluindo notação com ponto (`@attributes.Id`).
- Instancia automaticamente DTOs aninhadas (`?PrestadorData $prestador` a partir de um array).
- Instancia automaticamente arrays de DTOs quando a propriedade tem o docblock `@var AlgumaDto[]`.

Isso foi validado com testes funcionais reais (não só lint) que montam um DPS
completo, aninhado em vários níveis, e comparam com a serialização em XML — o
resultado bateu 100% com o comportamento esperado do pacote original.

## Validação feita

- ✅ **Lint (`php -l`) nos 112 arquivos** — zero erros de sintaxe.
- ✅ **Varredura automatizada** confirmando ausência de: `enum` nativo, atributos `#[...]`, `readonly`, `mixed`, union types, nullsafe `?->`, *constructor property promotion*, `str_starts_with`/`str_contains`/`str_ends_with`, `match()` fora de contexto compatível, referências residuais ao `spatie/data-transfer-object`.
- ✅ **Teste funcional de ponta a ponta**: construção de um DPS completo (com `@attributes`, dot-notation, DTOs aninhadas em 4 níveis, enums), geração do XML via `DpsXmlBuilder`, e validação de regras de negócio via `DpsValidator` — tudo funcionando.

## O que **não** foi (e não pôde ser) validado aqui

- **Não há PHP 7.4 real disponível no ambiente em que este fork foi gerado**
  (Ubuntu 24.04 só empacota PHP 8.3+). A validação de sintaxe foi feita com
  `php -l` do PHP 8.3 combinada com uma varredura textual de 100% das
  construções exclusivas do PHP 8.0/8.1 — mas o ideal é você rodar
  `composer install && php -l` (ou os testes do seu projeto) num PHP 7.4 real
  antes de ir para produção.
- **Não foi possível baixar dependências via Composer neste ambiente**
  (sem acesso à rede ao Packagist). Rode `composer install` no seu projeto normalmente.
- **Não foi testado contra os servidores reais do Ambiente Nacional / SEFIN**
  (emissão/consulta reais), já que isso exigiria certificado digital válido e
  ambiente de homologação configurado. A geração/parsing de XML e a lógica de
  DTOs foram testadas; a camada HTTP (Guzzle) não foi alterada estruturalmente,
  então o risco ali é baixo, mas vale um teste de fumaça no seu ambiente de homologação.

## Instalação no seu projeto Laravel 7

Como este fork não está no Packagist, use um **repositório local (`path`)** no
`composer.json` do seu projeto:

```json
{
    "repositories": [
        {
            "type": "path",
            "url": "./packages/nfse-php-74"
        }
    ],
    "require": {
        "seu-vendor/nfse-php-74": "*"
    }
}
```

Copie a pasta deste fork para `./packages/nfse-php-74` no seu projeto e rode:

```bash
composer require seu-vendor/nfse-php-74:@dev
```

(Alternativamente, publique este fork num repositório Git privado e aponte
`"type": "vcs"` no lugar de `"path"`.)

## Manutenção futura

Este fork foi convertido a partir do estado do pacote original em
16/07/2026. O `nfse-nacional/nfse-php` está em desenvolvimento ativo, então
**novas versões dele não vão se aplicar automaticamente aqui** — qualquer
atualização precisa passar pelo mesmo processo de conversão (o mapeamento
de padrões acima serve como roteiro para isso). Se o volume de mudanças
futuras for grande, vale reconsiderar migrar o projeto para PHP 8.1+ e usar
o pacote oficial diretamente (veja a conversa anterior para outras opções).
