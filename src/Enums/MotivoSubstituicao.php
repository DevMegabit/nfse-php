<?php

namespace Nfse\Enums;

/**
 * Motivo da substituição de NFS-e
 *
 * Baseado no schema: TSMotivoSubst
 */
final class MotivoSubstituicao
{
    public const DesenquadramentoSimplesNacional = '01';
    public const EnquadramentoSimplesNacional = '02';
    public const InclusaoRetroativaImunidadeIsencao = '03';
    public const ExclusaoRetroativaImunidadeIsencao = '04';
    public const RejeicaoNfs = '05';
    public const Outros = '99';

    private const DESCRIPTIONS = [
        self::DesenquadramentoSimplesNacional => 'Desenquadramento de NFS-e do Simples Nacional',
        self::EnquadramentoSimplesNacional => 'Enquadramento de NFS-e no Simples Nacional',
        self::InclusaoRetroativaImunidadeIsencao => 'Inclusão Retroativa de Imunidade/Isenção para NFS-e',
        self::ExclusaoRetroativaImunidadeIsencao => 'Exclusão Retroativa de Imunidade/Isenção para NFS-e',
        self::RejeicaoNfs => 'Rejeição de NFS-e pelo tomador ou pelo intermediário se responsável pelo recolhimento do tributo',
        self::Outros => 'Outros',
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
