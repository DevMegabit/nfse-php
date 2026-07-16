<?php

namespace Nfse\Enums;

/**
 * Código da Situação Tributária do PIS/COFINS
 *
 * Baseado no schema: TSCST
 */
final class CstPisCofins
{
    public const Nenhum = '00';
    public const OperacaoTributavelAliquotaBasica = '01';
    public const OperacaoTributavelAliquotaDiferenciada = '02';
    public const OperacaoTributavelAliquotaPorUnidade = '03';
    public const OperacaoTributavelMonofasicaAliquotaZero = '04';
    public const OperacaoTributavelSubstituicaoTributaria = '05';
    public const OperacaoTributavelAliquotaZero = '06';
    public const OperacaoIsenta = '07';
    public const OperacaoSemIncidencia = '08';
    public const OperacaoComSuspensao = '09';
    public const OutrasOperacoesSaida = '49';
    public const CreditoReceitaTributadaMercadoInterno = '50';
    public const CreditoReceitaNaoTributadaMercadoInterno = '51';
    public const CreditoReceitaExportacao = '52';
    public const CreditoReceitasTributadasENaoTributadasMercadoInterno = '53';
    public const CreditoReceitasTributadasMercadoInternoEExportacao = '54';
    public const CreditoReceitasNaoTributadasMercadoInternoEExportacao = '55';
    public const CreditoReceitasTributadasNaoTributadasEExportacao = '56';
    public const CreditoPresumidoReceitaTributadaMercadoInterno = '60';
    public const CreditoPresumidoReceitaNaoTributadaMercadoInterno = '61';
    public const CreditoPresumidoReceitaExportacao = '62';
    public const CreditoPresumidoReceitasTributadasENaoTributadasMercadoInterno = '63';
    public const CreditoPresumidoReceitasTributadasMercadoInternoEExportacao = '64';
    public const CreditoPresumidoReceitasNaoTributadasMercadoInternoEExportacao = '65';
    public const CreditoPresumidoReceitasTributadasNaoTributadasEExportacao = '66';
    public const CreditoPresumidoOutrasOperacoes = '67';
    public const AquisicaoSemDireitoCredito = '70';
    public const AquisicaoComIsencao = '71';
    public const AquisicaoComAliquotaZero = '72';
    public const AquisicaoComSuspensao = '73';
    public const AquisicaoSemIncidencia = '74';
    public const AquisicaoSubstituicaoTributaria = '75';
    public const OutrasOperacoesEntrada = '98';
    public const OutrasOperacoes = '99';

    private const DESCRIPTIONS = [
        self::Nenhum => 'Nenhum',
        self::OperacaoTributavelAliquotaBasica => 'Operação Tributável com Alíquota Básica',
        self::OperacaoTributavelAliquotaDiferenciada => 'Operação Tributável com Alíquota Diferenciada',
        self::OperacaoTributavelAliquotaPorUnidade => 'Operação Tributável com Alíquota por Unidade de Medida de Produto',
        self::OperacaoTributavelMonofasicaAliquotaZero => 'Operação Tributável Monofásica - Revenda a Alíquota Zero',
        self::OperacaoTributavelSubstituicaoTributaria => 'Operação Tributável por Substituição Tributária',
        self::OperacaoTributavelAliquotaZero => 'Operação Tributável a Alíquota Zero',
        self::OperacaoIsenta => 'Operação Isenta da Contribuição',
        self::OperacaoSemIncidencia => 'Operação sem Incidência da Contribuição',
        self::OperacaoComSuspensao => 'Operação com Suspensão da Contribuição',
        self::OutrasOperacoesSaida => 'Outras Operações de Saída',
        self::CreditoReceitaTributadaMercadoInterno => 'Operação com Direito a Crédito - Vinculada Exclusivamente a Receita Tributada no Mercado Interno',
        self::CreditoReceitaNaoTributadaMercadoInterno => 'Operação com Direito a Crédito - Vinculada Exclusivamente a Receita Não Tributada no Mercado Interno',
        self::CreditoReceitaExportacao => 'Operação com Direito a Crédito - Vinculada Exclusivamente a Receita de Exportação',
        self::CreditoReceitasTributadasENaoTributadasMercadoInterno => 'Operação com Direito a Crédito - Vinculada a Receitas Tributadas e Não-Tributadas no Mercado Interno',
        self::CreditoReceitasTributadasMercadoInternoEExportacao => 'Operação com Direito a Crédito - Vinculada a Receitas Tributadas no Mercado Interno e de Exportação',
        self::CreditoReceitasNaoTributadasMercadoInternoEExportacao => 'Operação com Direito a Crédito - Vinculada a Receitas Não-Tributadas no Mercado Interno e de Exportação',
        self::CreditoReceitasTributadasNaoTributadasEExportacao => 'Operação com Direito a Crédito - Vinculada a Receitas Tributadas e Não-Tributadas no Mercado Interno, e de Exportação',
        self::CreditoPresumidoReceitaTributadaMercadoInterno => 'Crédito Presumido - Operação de Aquisição Vinculada Exclusivamente a Receita Tributada no Mercado Interno',
        self::CreditoPresumidoReceitaNaoTributadaMercadoInterno => 'Crédito Presumido - Operação de Aquisição Vinculada Exclusivamente a Receita Não Tributada no Mercado Interno',
        self::CreditoPresumidoReceitaExportacao => 'Crédito Presumido - Operação de Aquisição Vinculada Exclusivamente a Receita de Exportação',
        self::CreditoPresumidoReceitasTributadasENaoTributadasMercadoInterno => 'Crédito Presumido - Operação de Aquisição Vinculada a Receitas Tributadas e Não-Tributadas no Mercado Interno',
        self::CreditoPresumidoReceitasTributadasMercadoInternoEExportacao => 'Crédito Presumido - Operação de Aquisição Vinculada a Receitas Tributadas no Mercado Interno e de Exportação',
        self::CreditoPresumidoReceitasNaoTributadasMercadoInternoEExportacao => 'Crédito Presumido - Operação de Aquisição Vinculada a Receitas Não-Tributadas no Mercado Interno e de Exportação',
        self::CreditoPresumidoReceitasTributadasNaoTributadasEExportacao => 'Crédito Presumido - Operação de Aquisição Vinculada a Receitas Tributadas e Não-Tributadas no Mercado Interno, e de Exportação',
        self::CreditoPresumidoOutrasOperacoes => 'Crédito Presumido - Outras Operações',
        self::AquisicaoSemDireitoCredito => 'Operação de Aquisição sem Direito a Crédito',
        self::AquisicaoComIsencao => 'Operação de Aquisição com Isenção',
        self::AquisicaoComAliquotaZero => 'Operação de Aquisição com Alíquota Zero',
        self::AquisicaoComSuspensao => 'Operação de Aquisição com Suspensão',
        self::AquisicaoSemIncidencia => 'Operação de Aquisição sem Incidência',
        self::AquisicaoSubstituicaoTributaria => 'Operação de Aquisição por Substituição Tributária',
        self::OutrasOperacoesEntrada => 'Outras Operações de Entrada',
        self::OutrasOperacoes => 'Outras Operações',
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
