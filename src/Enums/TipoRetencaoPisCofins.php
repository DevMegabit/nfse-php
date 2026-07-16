<?php

namespace Nfse\Enums;

/**
 * Tipo de Retenção do PIS/COFINS e CSLL
 */
final class TipoRetencaoPisCofins
{
    public const NaoRetidos = 0;
    public const PisCofinsRetido = 1;
    public const PisCofinsNaoRetido = 2;
    public const Retidos = 3;
    public const PisCofinsRetidosCsllNaoRetido = 4;
    public const PisRetidoCofinsCsllNaoRetido = 5;
    public const CofinsRetidoPisCsllNaoRetido = 6;
    public const PisNaoRetidoCofinsCsllRetidos = 7;
    public const PisCofinsNaoRetidosCsllRetido = 8;
    public const CofinsNaoRetidoPisCsllRetidos = 9;

    private const DESCRIPTIONS = [
        self::NaoRetidos => 'PIS/COFINS/CSLL Não Retidos',
        self::PisCofinsRetido => 'PIS/COFINS Retido',
        self::PisCofinsNaoRetido => 'PIS/COFINS Não Retido',
        self::Retidos => 'PIS/COFINS/CSLL Retidos',
        self::PisCofinsRetidosCsllNaoRetido => 'PIS/COFINS Retidos, CSLL Não Retido',
        self::PisRetidoCofinsCsllNaoRetido => 'PIS Retido, COFINS/CSLL Não Retido',
        self::CofinsRetidoPisCsllNaoRetido => 'COFINS Retido, PIS/CSLL Não Retido',
        self::PisNaoRetidoCofinsCsllRetidos => 'PIS Não Retido, COFINS/CSLL Retidos',
        self::PisCofinsNaoRetidosCsllRetido => 'PIS/COFINS Não Retidos, CSLL Retido',
        self::CofinsNaoRetidoPisCsllRetidos => 'COFINS Não Retido, PIS/CSLL Retidos',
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
