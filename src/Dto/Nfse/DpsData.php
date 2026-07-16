<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class DpsData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'versao' => '@attributes.versao',
        'infDps' => 'infDPS',
    ];

    public ?string $versao = null;

    public ?InfDpsData $infDps = null;
}
