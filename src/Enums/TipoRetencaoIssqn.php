<?php

namespace Nfse\Enums;

/**
 * Tipo de Retenção do ISSQN
 */
final class TipoRetencaoIssqn
{
    public const NaoRetido = 1;
    public const RetidoTomador = 2;
    public const RetidoIntermediario = 3;

    private const DESCRIPTIONS = [
        self::NaoRetido => 'Não Retido',
        self::RetidoTomador => 'Retido pelo Tomador',
        self::RetidoIntermediario => 'Retido pelo Intermediário',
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
