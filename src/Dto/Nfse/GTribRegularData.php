<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

/**
 * [TCRTCInfoTributosTribRegular] Informações da Tributação Regular.
 */
class GTribRegularData extends Dto
{
    /**
     * Código de Situação Tributária do IBS e da CBS de tributação regular.
     */
    public ?string $CSTReg = null;

    /**
     * Código de Classificação Tributária do IBS e da CBS de tributação regular.
     */
    public ?string $cClassTribReg = null;
}
