<?php

namespace Nfse\Enums;

/**
 * Tributação do ISSQN
 */
final class TributacaoIssqn
{
    public const OperacaoTributavel = 1;
    public const Imunidade = 2;
    public const ExportacaoServico = 3;
    public const NaoIncidencia = 4;

    private const DESCRIPTIONS = [
        self::OperacaoTributavel => 'Operação tributável',
        self::Imunidade => 'Imunidade',
        self::ExportacaoServico => 'Exportação de serviço',
        self::NaoIncidencia => 'Não Incidência',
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
