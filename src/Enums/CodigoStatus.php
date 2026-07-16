<?php

namespace Nfse\Enums;

/**
 * Código de Status da NFS-e
 *
 * Baseado no schema: cStat
 */
final class CodigoStatus
{
    public const NfseGerada = 100;
    public const NfseSubstituicaoGerada = 101;
    public const NfseDecisaoJudicial = 102;
    public const NfseAvulsa = 103;
    public const NfseMei = 107;

    private const DESCRIPTIONS = [
        self::NfseGerada => 'NFS-e Gerada',
        self::NfseSubstituicaoGerada => 'NFS-e de Substituição Gerada',
        self::NfseDecisaoJudicial => 'NFS-e de Decisão Judicial',
        self::NfseAvulsa => 'NFS-e Avulsa',
        self::NfseMei => 'NFS-e MEI',
    ];

    /**
     * Retorna a descricao textual do valor informado.
     */
    public static function description($value): string
    {
        return self::DESCRIPTIONS[$value] ?? '';
    }

    /**
     * Alias de description() (equivalente ao antigo ->label()).
     */
    public static function label($value): string
    {
        return self::description($value);
    }

    /**
     * Equivalente ao antigo EnumClass::tryFrom($value).
     * Retorna o proprio valor se for valido, ou null.
     */
    public static function tryFrom($value)
    {
        return isset(self::DESCRIPTIONS[$value]) ? $value : null;
    }

    public static function isValid($value): bool
    {
        return isset(self::DESCRIPTIONS[$value]);
    }

    /**
     * @return array<int, int>
     */
    public static function values(): array
    {
        return array_keys(self::DESCRIPTIONS);
    }
}
