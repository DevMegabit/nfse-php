<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class DesbloqueioPorOficioData extends Dto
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
        'idBloqueioOficio' => 'idBloqOfic',
    ];

    public ?string $descricao = null;

    public ?string $cpfAgenteTributario = null;

    public ?string $idBloqueioOficio = null;
}
