<?php

namespace Nfse\Validator;

use DOMDocument;

class XsdValidator
{
    /**
     * Valida uma string XML contra um arquivo XSD.
     */
    public function validate(string $xml, string $xsdPath): ValidationResult
    {
        $dom = new DOMDocument();

        $previousUseErrors = libxml_use_internal_errors(true);
        libxml_clear_errors();

        $dom->loadXML($xml);
        $isValid = $dom->schemaValidate($xsdPath);

        $errors = [];
        if (! $isValid) {
            foreach (libxml_get_errors() as $error) {
                $errors[] = sprintf('Linha %d: %s', $error->line, trim($error->message));
            }
        }

        libxml_clear_errors();
        libxml_use_internal_errors($previousUseErrors);

        if (! $isValid) {
            return ValidationResult::failure($errors);
        }

        return ValidationResult::success();
    }

    /**
     * Valida o XML de um DPS contra o XSD oficial da versão informada.
     */
    public function validateDps(string $xml, ?string $versao = null): ValidationResult
    {
        $versao = $versao ?: '1.01';
        $xsdPath = $this->schemasPath() . '/' . $versao . '/DPS_v' . $versao . '.xsd';

        if (! file_exists($xsdPath)) {
            return ValidationResult::failure([
                sprintf('Schema XSD não encontrado para a versão %s do DPS.', $versao),
            ]);
        }

        return $this->validate($xml, $xsdPath);
    }

    private function schemasPath(): string
    {
        return dirname(__DIR__, 2) . '/schemas';
    }
}
