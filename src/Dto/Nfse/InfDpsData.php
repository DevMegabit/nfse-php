<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class InfDpsData extends Dto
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
        'dataEmissao' => 'dhEmi',
        'versaoAplicativo' => 'verAplic',
        'serie' => 'serie',
        'numeroDps' => 'nDPS',
        'dataCompetencia' => 'dCompet',
        'tipoEmitente' => 'tpEmit',
        'codigoLocalEmissao' => 'cLocEmi',
        'motivoEmissaoTomadorIntermediario' => 'cMotivoEmisTI',
        'finalidadeNfse' => 'finNFSe',
        'chaveNfseRejeitada' => 'chNFSeRej',
        'substituicao' => 'subst',
        'prestador' => 'prest',
        'tomador' => 'toma',
        'indicadorDestinatario' => 'indDest',
        'destinatario' => 'dest',
        'intermediario' => 'interm',
        'servico' => 'serv',
        'ibscbs' => 'IBSCBS',
        'valores' => 'valores',
    ];

    /**
     * Identificador da tag a ser assinada.
     * Formado por: "DPS" + Cód.Mun.Emi. + Tipo Inscrição + Inscrição + Série + Número.
     */
    public ?string $id = null;

    /**
     * Ambiente de emissão.
     * 1 - Produção
     * 2 - Homologação
     */
    public ?string $tipoAmbiente = null;

    /**
     * Data e hora de emissão da DPS.
     * Formato: AAAA-MM-DDThh:mm:ssTZD
     */
    public ?string $dataEmissao = null;

    /**
     * Versão do aplicativo emissor.
     */
    public ?string $versaoAplicativo = null;

    /**
     * Série da DPS.
     */
    public ?string $serie = null;

    /**
     * Número da DPS.
     */
    public ?string $numeroDps = null;

    /**
     * Data de competência da DPS.
     * Formato: AAAA-MM-DD
     */
    public ?string $dataCompetencia = null;

    /**
     * Tipo de emitente da DPS.
     * 1 - Prestador
     * 2 - Tomador
     * 3 - Intermediário
     */
    public ?string $tipoEmitente = null;

    /**
     * Código do município emissor da DPS (IBGE).
     */
    public ?string $codigoLocalEmissao = null;

    /**
     * Motivo da emissão da DPS pelo Tomador ou Intermediário.
     * Obrigatório se tpEmit = 2 ou 3.
     */
    public ?string $motivoEmissaoTomadorIntermediario = null;

    /**
     * [TSRTCFinNFSe] Finalidade da emissão da NFS-e. Valor fixo 0 (NFS-e regular).
     * Leiaute da NT 009 (produção restrita desde 20/10/2026): obrigatório em infDPS,
     * entre cMotivoEmisTI e chNFSeRej, e não vai mais no grupo IBSCBS.
     * No leiaute anterior fica nulo e o finNFSe vai em IbscbsData.
     */
    public ?string $finalidadeNfse = null;

    /**
     * Chave de acesso da NFS-e rejeitada.
     * Obrigatório se cMotivoEmisTI = 4.
     */
    public ?string $chaveNfseRejeitada = null;

    /**
     * Informações de substituição de NFS-e.
     */
    public ?SubstituicaoData $substituicao = null;

    /**
     * Dados do prestador do serviço.
     */
    public ?PrestadorData $prestador = null;

    /**
     * Dados do tomador do serviço.
     */
    public ?TomadorData $tomador = null;

    /**
     * [TSRTCIndDest] Leiaute 1.02 (obrigatório): destinatário dos serviços.
     * 0 - o próprio tomador/adquirente
     * 1 - outra pessoa (informar destinatario)
     * Nulo no 1.02: usa IbscbsData::$indDest, ou 0.
     */
    public ?int $indicadorDestinatario = null;

    /**
     * [TCRTCInfoDest] Leiaute 1.02: destinatário, quando indicadorDestinatario = 1.
     */
    public ?DestinatarioData $destinatario = null;

    /**
     * Dados do intermediário do serviço.
     */
    public ?IntermediarioData $intermediario = null;

    /**
     * Dados do serviço prestado.
     */
    public ?ServicoData $servico = null;

    /**
     * Grupo de informações declaradas pelo emitente referentes ao IBS e à CBS.
     */
    public ?IbscbsData $ibscbs = null;

    /**
     * Valores do serviço e tributos.
     */
    public ?ValoresData $valores = null;
}
