<?php

namespace Nfse\Enums;

/**
 * Tipo de Ambiente do Sistema Nacional NFS-e
 *
 * Baseado no schema: TSTipoAmbiente
 */
final class TipoAmbiente
{
    public const Producao = '1';
    public const Homologacao = '2';

    private const DESCRIPTIONS = [
        self::Producao => 'Produção',
        self::Homologacao => 'Homologação',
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
