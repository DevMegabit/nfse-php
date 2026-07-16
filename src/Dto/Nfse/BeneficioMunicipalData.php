<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class BeneficioMunicipalData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'codigoBeneficio' => 'nBM',
        'percentualReducaoBcBm' => 'pRedBCBM',
        'valorReducaoBcBm' => 'vRedBCBM',
    ];

    /**
     * Código de identificação do Benefício Municipal.
     */
    public ?string $codigoBeneficio = null;

    /**
     * Percentual de redução da base de cálculo referente ao benefício municipal.
     */
    public ?float $percentualReducaoBcBm = null;

    /**
     * Valor monetário de redução da base de cálculo referente ao benefício municipal.
     */
    public ?float $valorReducaoBcBm = null;
}
