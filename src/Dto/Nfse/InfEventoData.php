<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class InfEventoData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'id' => '@attributes.Id',
        'versaoAplicativo' => 'verAplic',
        'ambiente' => 'ambGer',
        'numeroSequencialEvento' => 'nSeqEvento',
        'dataHoraProcessamento' => 'dhProc',
        'numeroDfe' => 'nDFe',
        'pedRegEvento' => 'pedRegEvento',
    ];

    public ?string $id = null;

    public ?string $versaoAplicativo = null;

    public ?int $ambiente = null;

    public ?int $numeroSequencialEvento = null;

    public ?string $dataHoraProcessamento = null;

    public ?string $numeroDfe = null;

    public ?PedRegEventoData $pedRegEvento = null;
}
