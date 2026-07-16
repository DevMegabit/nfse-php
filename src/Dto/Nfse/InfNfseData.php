<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class InfNfseData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'id' => '@attributes.Id',
        'numeroNfse' => 'nNFSe',
        'numeroDfse' => 'nDFSe',
        'codigoVerificacao' => 'cVerif',
        'dataProcessamento' => 'dhProc',
        'ambienteGerador' => 'ambGer',
        'versaoAplicativo' => 'verAplic',
        'processoEmissao' => 'procEmi',
        'localEmissao' => 'xLocEmi',
        'localPrestacao' => 'xLocPrestacao',
        'codigoLocalIncidencia' => 'cLocIncid',
        'nomeLocalIncidencia' => 'xLocIncid',
        'descricaoTributacaoNacional' => 'xTribNac',
        'descricaoTributacaoMunicipal' => 'xTribMun',
        'descricaoNbs' => 'xNBS',
        'tipoEmissao' => 'tpEmis',
        'codigoStatus' => 'cStat',
        'outrasInformacoes' => 'xOutInf',
        'dps' => 'DPS',
        'emitente' => 'emit',
        'valores' => 'valores',
    ];

    /**
     * Identificador da NFS-e.
     */
    public ?string $id = null;

    /**
     * Número da NFS-e.
     */
    public ?string $numeroNfse = null;

    /**
     * Número do DFe.
     */
    public ?string $numeroDfse = null;

    /**
     * Código de verificação.
     */
    public ?string $codigoVerificacao = null;

    /**
     * Data e hora de processamento.
     */
    public ?string $dataProcessamento = null;

    /**
     * Ambiente gerador.
     */
    public ?string $ambienteGerador = null;

    /**
     * Versão do aplicativo.
     */
    public ?string $versaoAplicativo = null;

    /**
     * Processo de emissão.
     */
    public ?string $processoEmissao = null;

    /**
     * Local de emissão (Nome).
     */
    public ?string $localEmissao = null;

    /**
     * Local de prestação (Nome).
     */
    public ?string $localPrestacao = null;

    /**
     * Código do local de incidência.
     */
    public ?string $codigoLocalIncidencia = null;

    /**
     * Local de incidência (Nome).
     */
    public ?string $nomeLocalIncidencia = null;

    /**
     * Descrição da tributação nacional.
     */
    public ?string $descricaoTributacaoNacional = null;

    /**
     * Descrição da tributação municipal.
     */
    public ?string $descricaoTributacaoMunicipal = null;

    /**
     * Descrição da NBS.
     */
    public ?string $descricaoNbs = null;

    /**
     * Tipo de Emissão.
     */
    public ?int $tipoEmissao = null;

    /**
     * Código de status.
     */
    public ?string $codigoStatus = null;

    /**
     * Outras Informações.
     */
    public ?string $outrasInformacoes = null;

    /**
     * Dados da DPS.
     */
    public ?DpsData $dps = null;

    /**
     * Dados do emitente.
     */
    public ?EmitenteData $emitente = null;

    /**
     * Valores da NFS-e.
     */
    public ?ValoresNfseData $valores = null;
}
