<?php

namespace Nfse\Enums;

/**
 * Motivo da não informação do NIF
 *
 * Baseado no schema: TSCNaoNIF
 */
final class MotivoNaoNif
{
    public const Dispensado = '1';
    public const NaoExigencia = '2';

    private const DESCRIPTIONS = [
        self::Dispensado => 'Dispensado do NIF',
        self::NaoExigencia => 'Não exigência do NIF',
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
