<?php

namespace Nfse\Enums;

/**
 * Processo de Emissão da DPS
 *
 * Baseado no schema: TSProcEmissao
 */
final class ProcessoEmissao
{
    public const WebService = '1';
    public const WebFisco = '2';
    public const AppFisco = '3';

    private const DESCRIPTIONS = [
        self::WebService => 'Emissão com aplicativo do contribuinte (via Web Service)',
        self::WebFisco => 'Emissão com aplicativo disponibilizado pelo fisco (Web)',
        self::AppFisco => 'Emissão com aplicativo disponibilizado pelo fisco (App)',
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
