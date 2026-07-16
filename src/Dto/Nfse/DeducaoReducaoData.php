<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class DeducaoReducaoData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'percentualDeducaoReducao' => 'pDR',
        'valorDeducaoReducao' => 'vDR',
        'documentos' => 'documentos',
    ];

    /**
     * Percentual de dedução/redução da base de cálculo.
     */
    public ?float $percentualDeducaoReducao = null;

    /**
     * Valor monetário de dedução/redução da base de cálculo.
     */
    public ?float $valorDeducaoReducao = null;

    /**
     * Documentos comprobatórios da dedução/redução.
     *
     * @var DocumentoDeducaoData[]|null
     */
    public ?array $documentos = null;
}
