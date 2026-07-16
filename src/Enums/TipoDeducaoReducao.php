<?php

namespace Nfse\Enums;

/**
 * Tipo de dedução/redução
 *
 * Baseado no schema: TSTpDedRed
 */
final class TipoDeducaoReducao
{
    public const Materiais = '1';
    public const Subempreitada = '2';
    public const Reembolso = '3';
    public const Outros = '99';

    private const DESCRIPTIONS = [
        self::Materiais => 'Materiais',
        self::Subempreitada => 'Subempreitada',
        self::Reembolso => 'Reembolso',
        self::Outros => 'Outros',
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
