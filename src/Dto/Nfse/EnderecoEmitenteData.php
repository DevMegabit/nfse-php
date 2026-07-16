<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class EnderecoEmitenteData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'logradouro' => 'xLgr',
        'numero' => 'nro',
        'complemento' => 'xCpl',
        'bairro' => 'xBairro',
        'codigoMunicipio' => 'cMun',
        'uf' => 'UF',
        'cep' => 'CEP',
    ];

    /**
     * Logradouro.
     */
    public ?string $logradouro = null;

    /**
     * Número.
     */
    public ?string $numero = null;

    /**
     * Complemento.
     */
    public ?string $complemento = null;

    /**
     * Bairro.
     */
    public ?string $bairro = null;

    /**
     * Código do município (IBGE).
     */
    public ?string $codigoMunicipio = null;

    /**
     * Sigla da UF.
     */
    public ?string $uf = null;

    /**
     * CEP.
     */
    public ?string $cep = null;
}
