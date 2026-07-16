<?php

namespace Nfse\Enums;

/**
 * Emitente da DPS
 *
 * Baseado no schema: TSEmitenteDPS
 */
final class EmitenteDPS
{
    public const Prestador = '1';
    public const Tomador = '2';
    public const Intermediario = '3';

    private const DESCRIPTIONS = [
        self::Prestador => 'Prestador',
        self::Tomador => 'Tomador',
        self::Intermediario => 'Intermediário',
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
