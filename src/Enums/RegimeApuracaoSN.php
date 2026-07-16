<?php

namespace Nfse\Enums;

/**
 * Regime de apuração dos tributos (SN)
 *
 * Baseado no schema: TSRegApTribSN
 */
final class RegimeApuracaoSN
{
    public const SimplesNacional = '1';
    public const Normal = '2';
    public const MicroempreendedorIndividual = '3';

    private const DESCRIPTIONS = [
        self::SimplesNacional => 'Regime de apuração dos tributos federais e municipal pelo SN',
        self::Normal => 'Regime de apuração dos tributos federais pelo SN e municipal pelo regime normal (ISSQN)',
        self::MicroempreendedorIndividual => 'Regime de apuração dos tributos pelo SN (MEI)',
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
