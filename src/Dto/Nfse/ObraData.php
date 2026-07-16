<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class ObraData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'inscricaoImobiliariaFiscal' => 'inscImobFisc',
        'codigoObra' => 'cObra',
        'endereco' => 'end',
    ];

    /**
     * Inscrição imobiliária fiscal da obra.
     */
    public ?string $inscricaoImobiliariaFiscal = null;

    /**
     * Código da obra.
     */
    public ?string $codigoObra = null;

    /**
     * Endereço da obra.
     */
    public ?EnderecoData $endereco = null;
}
