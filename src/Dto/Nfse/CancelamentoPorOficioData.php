<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

/**
 * DTO para evento e305101 - Cancelamento de NFS-e Por Ofício
 * Baseado em TE305101 do schema tiposEventos_v1.01.xsd
 * Cancelamento iniciado por determinação ou ordem oficial da administração tributária
 */
class CancelamentoPorOficioData extends Dto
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
        'numeroProcessoAdministrativo' => 'nProcAdm',
        'descricaoProcessoAdministrativo' => 'xProcAdm',
    ];

    /**
     * Descrição do Evento: "Cancelamento de NFS-e por Ofício"
     */
    public ?string $descricao = null;

    /**
     * CPF do agente da administração tributária municipal que efetuou
     * o cancelamento por ofício de NFS-e
     */
    public ?string $cpfAgenteTributario = null;

    /**
     * Número do processo administrativo municipal vinculado ao
     * cancelamento de NFS-e por ofício
     */
    public ?string $numeroProcessoAdministrativo = null;

    /**
     * Descrição para explicitar o motivo indicado neste evento
     */
    public ?string $descricaoProcessoAdministrativo = null;
}
