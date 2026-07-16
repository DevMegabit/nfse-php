<?php

namespace Nfse\Enums;

/**
 * Tipo de NSU para consulta no ADN
 */
final class TipoNsu
{
    public const Recepcao = 'RECEPCAO';
    public const Distribuicao = 'DISTRIBUICAO';
    public const Geral = 'GERAL';
    public const Mei = 'MEI';

    private const DESCRIPTIONS = [
        self::Recepcao => 'Recepção',
        self::Distribuicao => 'Distribuição',
        self::Geral => 'Geral',
        self::Mei => 'MEI',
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
