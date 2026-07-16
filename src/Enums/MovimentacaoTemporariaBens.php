<?php

namespace Nfse\Enums;

/**
 * Vínculo da Operação à Movimentação Temporária de Bens
 *
 * Baseado no schema: TSMovTempBens
 */
final class MovimentacaoTemporariaBens
{
    public const Nenhum = '0';
    public const Nao = '1';
    public const SimImportacao = '2';
    public const SimExportacao = '3';

    private const DESCRIPTIONS = [
        self::Nenhum => 'Nenhum',
        self::Nao => 'Não',
        self::SimImportacao => 'Sim (Importação)',
        self::SimExportacao => 'Sim (Exportação)',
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
