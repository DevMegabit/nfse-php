<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

/**
 * [TCRTCInfoIBSCBS] Grupo de informações declaradas pelo emitente
 * referentes ao IBS e à CBS (elemento IBSCBS filho de infDPS).
 */
class IbscbsData extends Dto
{
    /**
     * [TSRTCFinNFSe] Finalidade da emissão da NFS-e. Valor fixo 0 (NFS-e regular).
     * Só no leiaute anterior à NT 009; no novo vai em InfDpsData::$finalidadeNfse.
     */
    public ?int $finNFSe = null;

    /**
     * [TSRTCIndFinal] Indica operação de uso ou consumo pessoal (art. 57).
     * 1 - Sim
     * 2 - Não
     */
    public ?int $indFinal = null;

    /**
     * [TSRTCCodIndOp] Código indicador da operação de fornecimento, conforme
     * tabela de código indicador de operação. Deve possuir relação com o
     * código do serviço (cTribNac) e com a NBS informada (cNBS).
     */
    public ?string $cIndOp = null;

    /**
     * [TSRTCIndDest] Destinatário dos serviços.
     * 0 - o destinatário é o próprio tomador/adquirente identificado na NFS-e
     * 1 - o destinatário não é o próprio adquirente
     */
    public ?int $indDest = null;

    /**
     * [TCRTCInfoValoresIBSCBS] Informações relativas aos valores do serviço
     * prestado para IBS e CBS.
     */
    public ?IbscbsValoresData $valores = null;
}
