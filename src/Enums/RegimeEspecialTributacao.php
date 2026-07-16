<?php

namespace Nfse\Enums;

/**
 * Regime Especial de Tributação
 *
 * Baseado no schema: TSRegEspTrib
 */
final class RegimeEspecialTributacao
{
    public const Nenhum = '0';
    public const AtoCooperado = '1';
    public const Estimativa = '2';
    public const MicroempresaMunicipal = '3';
    public const NotarioOuRegistrador = '4';
    public const ProfissionalAutonomo = '5';
    public const SociedadeDeProfissionais = '6';
    public const NaoInformadoIdentificado7 = '7';
    public const NaoInformadoIdentificado8 = '8';
    public const NaoInformadoIdentificado9 = '9';
    public const NaoInformadoIdentificado10 = '10';

    private const DESCRIPTIONS = [
        self::Nenhum => 'Nenhum',
        self::AtoCooperado => 'Ato Cooperado (Cooperativa)',
        self::Estimativa => 'Estimativa',
        self::MicroempresaMunicipal => 'Microempresa Municipal',
        self::NotarioOuRegistrador => 'Notário ou Registrador',
        self::ProfissionalAutonomo => 'Profissional Autônomo',
        self::SociedadeDeProfissionais => 'Sociedade de Profissionais',
        self::NaoInformadoIdentificado7 => 'Não Informado Identificado 7',
        self::NaoInformadoIdentificado8 => 'Não Informado Identificado 8',
        self::NaoInformadoIdentificado9 => 'Não Informado Identificado 9',
        self::NaoInformadoIdentificado10 => 'Não Informado Identificado 10',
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
