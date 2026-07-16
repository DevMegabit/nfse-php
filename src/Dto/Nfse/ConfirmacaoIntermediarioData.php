<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class ConfirmacaoIntermediarioData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'descricao' => 'xDesc',
    ];

    public ?string $descricao = null;
}
