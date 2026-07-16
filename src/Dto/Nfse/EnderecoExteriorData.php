<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class EnderecoExteriorData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'codigoPais' => 'cPais',
        'codigoEnderecamentoPostal' => 'cEndPost',
        'cidade' => 'xCidade',
        'estadoProvinciaRegiao' => 'xEstProvReg',
    ];

    /**
     * Código do país (ISO2).
     */
    public ?string $codigoPais = null;

    /**
     * Código de endereçamento postal.
     */
    public ?string $codigoEnderecamentoPostal = null;

    /**
     * Nome da cidade.
     */
    public ?string $cidade = null;

    /**
     * Estado, província ou região.
     */
    public ?string $estadoProvinciaRegiao = null;
}
