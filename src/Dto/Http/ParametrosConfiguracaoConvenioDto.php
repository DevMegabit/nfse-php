<?php

namespace Nfse\Dto\Http;

use Nfse\Dto\Dto;

class ParametrosConfiguracaoConvenioDto extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'aderenteAmbienteNacional' => 'aderenteAmbienteNacional',
        'aderenteEmissorNacional' => 'aderenteEmissorNacional',
        'situacaoEmissaoPadraoContribuintesRFB' => 'situacaoEmissaoPadraoContribuintesRFB',
        'aderenteMAN' => 'aderenteMAN',
        'permiteAproveitametoDeCreditos' => 'permiteAproveitametoDeCreditos',
    ];

    public ?int $aderenteAmbienteNacional = null;

    public ?int $aderenteEmissorNacional = null;

    public ?int $situacaoEmissaoPadraoContribuintesRFB = null;

    public ?int $aderenteMAN = null;

    public ?bool $permiteAproveitametoDeCreditos = null;
}
