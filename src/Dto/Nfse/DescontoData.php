<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class DescontoData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'valorDescontoIncondicionado' => 'vDescIncond',
        'valorDescontoCondicionado' => 'vDescCond',
    ];

    /**
     * Valor do desconto incondicionado.
     */
    public ?float $valorDescontoIncondicionado = null;

    /**
     * Valor do desconto condicionado.
     */
    public ?float $valorDescontoCondicionado = null;
}
