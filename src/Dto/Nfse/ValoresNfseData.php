<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class ValoresNfseData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'valorCalculadoDeducaoReducao' => 'vCalcDR',
        'tipoBeneficioMunicipal' => 'tpBM',
        'valorCalculadoBeneficioMunicipal' => 'vCalcBM',
        'baseCalculo' => 'vBC',
        'aliquotaAplicada' => 'pAliqAplic',
        'valorIssqn' => 'vISSQN',
        'valorTotalRetido' => 'vTotalRet',
        'valorLiquido' => 'vLiq',
    ];

    /**
     * Valor calculado de Dedução/Redução.
     */
    public ?float $valorCalculadoDeducaoReducao = null;

    /**
     * Tipo de Benefício Municipal.
     */
    public ?int $tipoBeneficioMunicipal = null;

    /**
     * Valor calculado de Benefício Municipal.
     */
    public ?float $valorCalculadoBeneficioMunicipal = null;

    /**
     * Valor da Base de Cálculo.
     */
    public ?float $baseCalculo = null;

    /**
     * Alíquota Aplicada.
     */
    public ?float $aliquotaAplicada = null;

    /**
     * Valor do ISSQN.
     */
    public ?float $valorIssqn = null;

    /**
     * Valor Total Retido.
     */
    public ?float $valorTotalRetido = null;

    /**
     * Valor Líquido da NFS-e.
     */
    public ?float $valorLiquido = null;
}
