<?php

namespace Nfse\Support;

use Nfse\Dto\Http\Endpoint;
use Nfse\Enums\TipoAmbiente;
use Nfse\Http\Contracts\EndpointResolver;
use Nfse\Http\NfseContext;

class SefinEndpointResolver implements EndpointResolver
{
    private const DEFAULT = [
        'production' => 'https://sefin.nfse.gov.br/SefinNacional',
        'homologation' => 'https://sefin.producaorestrita.nfse.gov.br/SefinNacional',
    ];

    /**
     * Leiaute 1.02 (NT 009). Em produção os endereços antigos seguem no 1.01
     * durante a transição; a produção restrita já está no 1.02 no endereço antigo.
     */
    private const DEFAULT_V2 = [
        'production' => 'https://sefin.nfse.gov.br/v2',
        'homologation' => 'https://sefin.producaorestrita.nfse.gov.br/SefinNacional',
    ];

    private const ENDPOINTS = [
        '3511102' => [
            'production' => 'https://164.152.60.237/nota/nacional',
            'homologation' => 'https://catanduva.prefeitura.rlz.com.br/nota/nacional',
        ],
    ];

    public function resolve(NfseContext $context): string
    {
        // Padrão
        $padrao = (string) $context->versaoLeiaute === '1.02' ? self::DEFAULT_V2 : self::DEFAULT;
        $endpoint = new Endpoint([
            'production' => $padrao['production'],
            'homologation' => $padrao['homologation'],
        ]);

        $codigo = $context->codigoMunicipio;

        if ($codigo && isset(self::ENDPOINTS[$codigo])) {
            $data = self::ENDPOINTS[$codigo];

            $endpoint = new Endpoint([
                'production' => $data['production'],
                'homologation' => $data['homologation'],
            ]);
        }

        // Se o cliente manda um personalizado
        if ($context->endpoint) {
            $endpoint = $context->endpoint;
        }

        return $context->ambiente === TipoAmbiente::Producao
            ? $endpoint->production
            : $endpoint->homologation;
    }
}
