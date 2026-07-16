<?php

namespace Nfse\Dto\Http;

use Nfse\Dto\Dto;

class AliquotaDto extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'incidencia' => 'Incidencia',
        'aliquota' => 'Aliq',
        'dataInicio' => 'DtIni',
        'dataFim' => 'DtFim',
    ];

    public ?string $incidencia = null;

    public ?float $aliquota = null;

    public ?string $dataInicio = null;

    public ?string $dataFim = null;
}
