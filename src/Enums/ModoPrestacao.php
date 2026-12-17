<?php

namespace Nfse\Enums;

/**
 * Modo de Prestação do Serviço (Comércio Exterior)
 *
 * Baseado no schema: TSMdPrestacao
 */
final class ModoPrestacao
{
    // Valores e descrições conforme o XSD (1.01 e 1.02)
    public const Desconhecido = '0';
    public const Transfronteirico = '1';
    public const ConsumoNoBrasil = '2';
    public const MovimentoTemporarioPF = '3';
    public const ConsumoExterior = '4';
    /** Só no leiaute 1.02. */
    public const ConsumoConcomitante = '5';

    /** @deprecated nome não corresponde ao XSD: '2' é Consumo no Brasil. */
    public const ConsumoNoExterior = '2';
    /** @deprecated nome não corresponde ao XSD: '3' é Movimento Temporário de PF. */
    public const PresencaComercialNoExterior = '3';
    /** @deprecated nome não corresponde ao XSD: '4' é Consumo no Exterior. */
    public const MovimentoTemporarioPessoasFisicas = '4';

    private const DESCRIPTIONS = [
        '1' => 'Transfronteiriço',
        '2' => 'Consumo no Brasil',
        '3' => 'Movimento Temporário de Pessoas Físicas',
        '4' => 'Consumo no Exterior',
        '5' => 'Consumo concomitante no território nacional e exterior',
        '0' => 'Desconhecido ou Não Aplicável',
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
