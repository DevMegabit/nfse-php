<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

/**
 * DTO para evento e105102 - Cancelamento de NFS-e por Substituição
 * Baseado em TE105102 do schema tiposEventos_v1.01.xsd
 */
class CancelamentoSubstituicaoData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'descricao' => 'xDesc',
        'codigoMotivo' => 'cMotivo',
        'descricaoMotivo' => 'xMotivo',
        'chaveNfseSubstituta' => 'chSubstituta',
    ];

    /**
     * Descrição do Evento: "Cancelamento de NFS-e por Substituicao"
     */
    public ?string $descricao = null;

    /**
     * Código de justificativa de cancelamento substituição
     */
    public ?string $codigoMotivo = null;

    /**
     * Descrição para explicitar o motivo indicado neste evento (opcional)
     */
    public ?string $descricaoMotivo = null;

    /**
     * Chave de Acesso da NFS-e substituta
     */
    public ?string $chaveNfseSubstituta = null;
}
