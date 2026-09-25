<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

/**
 * [TCRTCInfoValoresIBSCBS] Informações relativas aos valores do serviço
 * prestado para IBS e CBS.
 */
class IbscbsValoresData extends Dto
{
    public ?IbscbsTribData $trib = null;
}
