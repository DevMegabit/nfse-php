<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class BloqueioPorOficioData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'descricao' => 'xDesc',
        'cpfAgenteTributario' => 'CPFAgTrib',
        'motivo' => 'xMotivo',
        'codigoEvento' => 'codEvento',
    ];

    public ?string $descricao = null;

    public ?string $cpfAgenteTributario = null;

    public ?string $motivo = null;

    public ?string $codigoEvento = null;
}
