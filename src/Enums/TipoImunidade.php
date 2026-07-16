<?php

namespace Nfse\Enums;

/**
 * Tipo de Imunidade do ISSQN
 */
final class TipoImunidade
{
    public const NaoInformado = 0;
    public const PatrimonioRendaServicos = 1;
    public const Templos = 2;
    public const PartidosSindicatosInstituicoes = 3;
    public const LivrosJornaisPeriodicos = 4;
    public const FonogramasVideofonogramas = 5;

    private const DESCRIPTIONS = [
        self::NaoInformado => 'Imunidade (tipo não informado na nota de origem)',
        self::PatrimonioRendaServicos => 'Patrimônio, renda ou serviços, uns dos outros (CF88, Art 150, VI, a)',
        self::Templos => 'Templos de qualquer culto (CF88, Art 150, VI, b)',
        self::PartidosSindicatosInstituicoes => 'Patrimônio, renda ou serviços dos partidos políticos, inclusive suas fundações, das entidades sindicais dos trabalhadores, das instituições de educação e de assistência social, sem fins lucrativos, atendidos os requisitos da lei (CF88, Art 150, VI, c)',
        self::LivrosJornaisPeriodicos => 'Livros, jornais, periódicos e o papel destinado a sua impressão (CF88, Art 150, VI, d)',
        self::FonogramasVideofonogramas => 'Fonogramas e videofonogramas musicais produzidos no Brasil (CF88, Art 150, VI, e)',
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
