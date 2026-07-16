<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class SubstituicaoData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'chaveNfseSubstituida' => 'chSubstda',
        'codigoMotivo' => 'cMotivo',
        'descricaoMotivo' => 'xMotivo',
    ];

    /**
     * Chave de acesso da NFS-e a ser substituída.
     */
    public ?string $chaveNfseSubstituida = null;

    /**
     * Código do motivo da substituição.
     * 01 - Desenquadramento de NFS-e do Simples Nacional
     * 02 - Enquadramento de NFS-e no Simples Nacional
     * 99 - Outros
     */
    public ?string $codigoMotivo = null;

    /**
     * Descrição do motivo da substituição.
     * Obrigatório se cMotivo = 99.
     */
    public ?string $descricaoMotivo = null;
}
