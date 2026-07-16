<?php

namespace Nfse\Enums;

/**
 * Opção pelo Simples Nacional
 *
 * Baseado no schema: TSOpSimpNac
 */
final class OpcaoSimplesNacional
{
    public const NaoOptante = '1';
    public const Mei = '2';
    public const MeEpp = '3';

    private const DESCRIPTIONS = [
        self::NaoOptante => 'Não Optante',
        self::Mei => 'Optante - Microempreendedor Individual (MEI)',
        self::MeEpp => 'Optante - Microempresa ou Empresa de Pequeno Porte (ME/EPP)',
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
