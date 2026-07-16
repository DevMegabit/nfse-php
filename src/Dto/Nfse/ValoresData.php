<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class ValoresData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'valorServicoPrestado' => 'vServPrest',
        'desconto' => 'vDescCondIncond',
        'deducaoReducao' => 'vDedRed',
        'tributacao' => 'trib',
    ];

    /**
     * Valor do serviço prestado.
     */
    public ?ValorServicoPrestadoData $valorServicoPrestado = null;

    /**
     * Descontos condicionados e incondicionados.
     */
    public ?DescontoData $desconto = null;

    /**
     * Deduções e reduções da base de cálculo.
     */
    public ?DeducaoReducaoData $deducaoReducao = null;

    /**
     * Informações sobre a tributação do serviço.
     */
    public ?TributacaoData $tributacao = null;
}
