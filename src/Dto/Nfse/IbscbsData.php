<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class IbscbsData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'indicadorZfmAlc' => 'indZFMALC',
    ];

    /**
     * Indicador da operação de fornecimento favorecido com alíquota zero de CBS.
     * 0 - Não
     * 1 - Sim
     */
    public ?int $indicadorZfmAlc = null;
}
