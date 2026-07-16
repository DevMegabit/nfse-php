<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class RegimeTributarioData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'opcaoSimplesNacional' => 'opSimpNac',
        'regimeApuracaoTributosSn' => 'regApTribSN',
        'regimeEspecialTributacao' => 'regEspTrib',
    ];

    /**
     * Opção pelo Simples Nacional.
     * 1 - Não Optante
     * 2 - Optante - Microempreendedor Individual (MEI)
     * 3 - Optante - Microempresa ou Empresa de Pequeno Porte (ME/EPP)
     */
    public ?string $opcaoSimplesNacional = null;

    /**
     * Regime de apuração dos tributos (SN).
     * Obrigatório se opSimpNac = 3.
     * 1 - Regime de apuração dos tributos federais e municipal pelo SN
     * 2 - Regime de apuração dos tributos federais pelo SN e municipal pelo regime normal (ISSQN)
     */
    public ?string $regimeApuracaoTributosSn = null;

    /**
     * Regime Especial de Tributação.
     * 0 - Nenhum
     * 1 - Ato Cooperado (Cooperativa)
     * 2 - Estimativa
     * 3 - Microempresa Municipal
     * 4 - Notário ou Registrador
     * 5 - Profissional Autônomo
     * 6 - Sociedade de Profissionais
     */
    public ?string $regimeEspecialTributacao = null;
}
