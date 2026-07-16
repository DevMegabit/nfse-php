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

    public function __construct(
        string $ambiente,
        ?string $certificatePath,
        string $certificatePassword,
        ?string $codigoMunicipio = null,
        ?\Nfse\Dto\Http\Endpoint $endpoint = null,
        ?string $certificateContent = null
    ) {
        $this->ambiente = $ambiente;
        $this->certificatePath = $certificatePath;
        $this->certificatePassword = $certificatePassword;
        $this->codigoMunicipio = $codigoMunicipio;
        $this->endpoint = $endpoint;
        $this->certificateContent = $certificateContent;

        if ($certificatePath === null && $certificateContent === null) {
            throw new \InvalidArgumentException('Informe certificatePath ou certificateContent.');
        }
    }
}