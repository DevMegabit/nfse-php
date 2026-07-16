<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class RejeicaoIntermediarioData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'descricao' => 'xDesc',
        'codigoMotivo' => 'infRej.cMotivo',
        'motivo' => 'infRej.xMotivo',
    ];

    public ?string $descricao = null;

    public ?string $codigoMotivo = null;

    public ?string $motivo = null;
}
