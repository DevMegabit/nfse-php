<?php

namespace Nfse\Enums;

/**
 * Indicador de informação de valor total de tributos
 */
final class IndicadorTotalTributos
{
    public const Nenhum = 0;
    public const Lei12741 = 1;
    public const SemInformacao = 2;

    private const DESCRIPTIONS = [
        self::Nenhum => 'Nenhum',
        self::Lei12741 => 'Valor total aproximado dos tributos federais, estaduais e municipais (Lei 12.741/12)',
        self::SemInformacao => 'Sem informação de tributos totais',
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
