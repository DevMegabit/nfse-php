<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class EnderecoData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'codigoMunicipio' => 'endNac.cMun',
        'cep' => 'endNac.CEP',
        'logradouro' => 'xLgr',
        'numero' => 'nro',
        'bairro' => 'xBairro',
        'complemento' => 'xCpl',
        'enderecoExterior' => 'endExt',
    ];

    /**
     * Código do município (IBGE).
     */
    public ?string $codigoMunicipio = null;

    /**
     * CEP.
     */
    public ?string $cep = null;

    /**
     * Logradouro.
     */
    public ?string $logradouro = null;

    /**
     * Número.
     */
    public ?string $numero = null;

    /**
     * Bairro.
     */
    public ?string $bairro = null;

    /**
     * Complemento.
     */
    public ?string $complemento = null;

    /**
     * Endereço no exterior.
     */
    public ?EnderecoExteriorData $enderecoExterior = null;
}
