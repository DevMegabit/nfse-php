<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class PedRegEventoData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'id' => '@attributes.Id',
        'infPedReg' => 'infPedReg',
        'versao' => 'versao',
    ];

    public ?string $id = null;

    public ?InfPedRegData $infPedReg = null;

    public string $versao = '1.01';
}
