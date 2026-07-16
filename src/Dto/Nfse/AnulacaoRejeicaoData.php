<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class AnulacaoRejeicaoData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'descricao' => 'xDesc',
        'cpfAgenteTributario' => 'infAnRej.CPFAgTrib',
        'idEventoManifestacaoRejeicao' => 'infAnRej.idEvManifRej',
        'motivo' => 'infAnRej.xMotivo',
    ];

    public ?string $descricao = null;

    public ?string $cpfAgenteTributario = null;

    public ?string $idEventoManifestacaoRejeicao = null;

    public ?string $motivo = null;
}
