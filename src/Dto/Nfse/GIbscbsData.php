<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class GIbscbsData extends Dto
{
    /**
     * Código de Situação Tributária do IBS e da CBS.
     */
    public ?string $CST = null;

    /**
     * Código de Classificação Tributária do IBS e da CBS.
     */
    public ?string $cClassTrib = null;

    /**
     * Código e classificação do crédito presumido de IBS e CBS (não obrigatório).
     */
    public ?string $cCredPres = null;

    /**
     * [TCRTCInfoTributosTribRegular] Informações da Tributação Regular (não obrigatório).
     */
    public ?GTribRegularData $gTribRegular = null;

    /**
     * [TCRTCInfoTributosDif] Informações relacionadas ao diferimento para IBS e CBS (não obrigatório).
     */
    public ?GDifData $gDif = null;
}
