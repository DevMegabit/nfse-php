<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

/**
 * [TCRTCInfoTributosDif] Informações relacionadas ao diferimento para IBS e CBS.
 */
class GDifData extends Dto
{
    /**
     * Percentual de diferimento para o IBS estadual.
     */
    public ?float $pDifUF = null;

    /**
     * Percentual de diferimento para o IBS municipal.
     */
    public ?float $pDifMun = null;

    /**
     * Percentual de diferimento para a CBS.
     */
    public ?float $pDifCBS = null;
}
