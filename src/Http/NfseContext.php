<?php

namespace Nfse\Http;

use Nfse\Enums\TipoAmbiente;

final class NfseContext
{
    /** @var string */
    public $ambiente;

    /** @var string|null */
    public $certificatePath;

    /** @var string */
    public $certificatePassword;

    /** @var string|null */
    public $codigoMunicipio;

    /** @var \Nfse\Dto\Http\Endpoint|null */
    public $endpoint;

    /** @var string|null */
    public $certificateContent;

    /**
     * Versão do leiaute (1.01 ou 1.02). No 1.02 a produção da Sefin Nacional
     * usa os endereços /v2; a produção restrita segue em /SefinNacional, que já
     * opera no 1.02.
     *
     * @var string
     */
    public $versaoLeiaute;

    public function __construct(
        string $ambiente,
        ?string $certificatePath,
        string $certificatePassword,
        ?string $codigoMunicipio = null,
        ?\Nfse\Dto\Http\Endpoint $endpoint = null,
        ?string $certificateContent = null,
        string $versaoLeiaute = '1.01'
    ) {
        $this->ambiente = $ambiente;
        $this->certificatePath = $certificatePath;
        $this->certificatePassword = $certificatePassword;
        $this->codigoMunicipio = $codigoMunicipio;
        $this->endpoint = $endpoint;
        $this->certificateContent = $certificateContent;
        $this->versaoLeiaute = $versaoLeiaute;

        if ($certificatePath === null && $certificateContent === null) {
            throw new \InvalidArgumentException('Informe certificatePath ou certificateContent.');
        }
    }
}