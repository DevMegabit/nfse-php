<?php

namespace Nfse\Dto\Http;

use Nfse\Dto\Dto;

class DistribuicaoNsuDto extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'nsu' => 'NSU',
        'chaveAcesso' => 'chAcesso',
        'dfeXmlGZipB64' => 'dfeXmlGZipB64',
    ];

    public ?int $nsu = null;

    public ?string $chaveAcesso = null;

    public ?string $dfeXmlGZipB64 = null;
}
