<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class AtividadeEventoData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'nome' => 'xNome',
        'dataInicio' => 'dtIni',
        'dataFim' => 'dtFim',
        'codigoMunicipio' => 'cMun',
        'idAtividadeEvento' => 'idAtvEvt',
        'endereco' => 'end',
    ];

    /**
     * Nome do evento ou atividade.
     */
    public ?string $nome = null;

    /**
     * Data de início do evento.
     * Formato: AAAA-MM-DD
     */
    public ?string $dataInicio = null;

    /**
     * Data de fim do evento.
     * Formato: AAAA-MM-DD
     */
    public ?string $dataFim = null;

    /**
     * Identificador da atividade ou evento.
     */
    public ?string $idAtividadeEvento = null;

    /**
     * Leiaute 1.02: código IBGE do município do evento, em hipóteses específicas
     * da NT 009 (item 2.14). Ignorado no 1.01.
     */
    public ?string $codigoMunicipio = null;

    /**
     * Endereço do evento.
     */
    public ?EnderecoData $endereco = null;
}
