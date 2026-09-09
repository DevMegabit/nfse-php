<?php

namespace Nfse\Http\Exceptions;

class XsdValidationException extends NfseApiException
{
    /** @var string[] */
    private array $validationErrors = [];

    /**
     * @param string[] $errors
     */
    public static function fromErrors(array $errors): self
    {
        $exception = new self('XML do DPS inválido conforme o XSD: ' . implode(' | ', $errors));
        $exception->validationErrors = $errors;

        return $exception;
    }

    /** @return string[] */
    public function getValidationErrors(): array
    {
        return $this->validationErrors;
    }
}
