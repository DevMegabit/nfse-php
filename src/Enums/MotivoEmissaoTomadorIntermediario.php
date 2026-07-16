<?php

namespace Nfse\Enums;

/**
 * Motivo da emissão da DPS pelo Tomador ou Intermediário
 *
 * Baseado no schema: TSMotivoEmisTI
 */
final class MotivoEmissaoTomadorIntermediario
{
    public const Rejeicao = '4';

    private const DESCRIPTIONS = [
        self::Rejeicao => 'Rejeição de NFS-e emitida pelo prestador',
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
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_keys(self::DESCRIPTIONS);
    }
}
