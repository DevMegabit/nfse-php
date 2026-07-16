<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class NfseData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'versao' => '@attributes.versao',
        'infNfse' => 'infNFSe',
        'infEvento' => 'infEvento',
    ];

    /**
     * Versão do leiaute.
     */
    public ?string $versao = null;

    /**
     * Informações da NFS-e.
     */
    public ?InfNfseData $infNfse = null;

    /**
     * Informações do Evento.
     */
    public ?InfEventoData $infEvento = null;

    /**
     * XML original retornado pela API da SEFIN Nacional.
     */
    public ?string $nfseXml = null;
}
