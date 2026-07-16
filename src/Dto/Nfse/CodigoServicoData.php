<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class CodigoServicoData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'codigoTributacaoNacional' => 'cTribNac',
        'codigoTributacaoMunicipal' => 'cTribMun',
        'descricaoServico' => 'xDescServ',
        'codigoNbs' => 'cNBS',
        'codigoCnae' => 'cCNAE',
        'codigoInternoContribuinte' => 'cIntContrib',
    ];

    /**
     * Código de tributação nacional (LC 116/03).
     */
    public ?string $codigoTributacaoNacional = null;

    /**
     * Código de tributação municipal.
     */
    public ?string $codigoTributacaoMunicipal = null;

    /**
     * Descrição do serviço.
     */
    public ?string $descricaoServico = null;

    /**
     * Código NBS (Nomenclatura Brasileira de Serviços).
     */
    public ?string $codigoNbs = null;

    /**
     * Código CNAE (Classificação Nacional de Atividades Econômicas).
     */
    public ?string $codigoCnae = null;

    /**
     * Código interno do serviço no sistema do contribuinte.
     */
    public ?string $codigoInternoContribuinte = null;
}
