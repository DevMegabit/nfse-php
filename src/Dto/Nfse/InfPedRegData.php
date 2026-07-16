<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class InfPedRegData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'id' => '@attributes.Id',
        'tipoAmbiente' => 'tpAmb',
        'versaoAplicativo' => 'verAplic',
        'dataHoraEvento' => 'dhEvento',
        'chaveNfse' => 'chNFSe',
        'cnpjAutor' => 'CNPJAutor',
        'cpfAutor' => 'CPFAutor',
        'nPedRegEvento' => 'nPedRegEvento',
        'e101101' => 'e101101',
        'e105102' => 'e105102',
        'e101103' => 'e101103',
        'e105104' => 'e105104',
        'e105105' => 'e105105',
        'e305101' => 'e305101',
        'e202201' => 'e202201',
        'e203202' => 'e203202',
        'e204203' => 'e204203',
        'e205204' => 'e205204',
        'e202205' => 'e202205',
        'e203206' => 'e203206',
        'e204207' => 'e204207',
        'e205208' => 'e205208',
        'e305102' => 'e305102',
        'e305103' => 'e305103',
        'e907202' => 'e907202',
        'e967203' => 'e967203',
    ];

    public ?string $id = null;

    public ?int $tipoAmbiente = null;

    public ?string $versaoAplicativo = null;

    public ?string $dataHoraEvento = null;

    public ?string $chaveNfse = null;

    public ?string $cnpjAutor = null;

    public ?string $cpfAutor = null;

    public int $nPedRegEvento = 1;

    public string $tipoEvento = '101101';

    /**
     * === CANCELAMENTOS ===
     */
    public ?CancelamentoData $e101101 = null;

    public ?CancelamentoSubstituicaoData $e105102 = null;

    public ?AnaliseFiscalSolicitacaoData $e101103 = null;

    public ?AnaliseFiscalData $e105104 = null;

    public ?AnaliseFiscalData $e105105 = null;

    public ?CancelamentoPorOficioData $e305101 = null;

    /**
     * === CONFIRMAÇÕES ===
     */
    public ?ConfirmacaoPrestadorData $e202201 = null;

    public ?ConfirmacaoTomadorData $e203202 = null;

    public ?ConfirmacaoIntermediarioData $e204203 = null;

    public ?ConfirmacaoTacitaData $e205204 = null;

    /**
     * === REJEIÇÕES ===
     */
    public ?RejeicaoPrestadorData $e202205 = null;

    public ?RejeicaoTomadorData $e203206 = null;

    public ?RejeicaoIntermediarioData $e204207 = null;

    public ?AnulacaoRejeicaoData $e205208 = null;

    /**
     * === AÇÕES POR OFÍCIO ===
     */
    public ?BloqueioPorOficioData $e305102 = null;

    public ?DesbloqueioPorOficioData $e305103 = null;

    /**
     * === RESERVADOS PELO SCHEMA ===
     * @var mixed
     */
    public $e907202 = null;

    /** @var mixed */
    public $e967203 = null;
}
