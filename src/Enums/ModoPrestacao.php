<?php

namespace Nfse\Enums;

/**
 * Modo de Prestação do Serviço (Comércio Exterior)
 *
 * Baseado no schema: TSMdPrestacao
 */
final class ModoPrestacao
{
    public const Desconhecido = '0';
    public const Transfronteirico = '1';
    public const ConsumoNoExterior = '2';
    public const PresencaComercialNoExterior = '3';
    public const MovimentoTemporarioPessoasFisicas = '4';

    private const DESCRIPTIONS = [
        self::Transfronteirico => 'Transfronteiriço',
        self::ConsumoNoExterior => 'Consumo no Exterior',
        self::PresencaComercialNoExterior => 'Presença Comercial no Exterior',
        self::MovimentoTemporarioPessoasFisicas => 'Movimento Temporário de Pessoas Físicas',
        self::Desconhecido => 'Desconhecido ou Não Aplicável',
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
