<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class ComercioExteriorData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'modoPrestacao' => 'mdPrestacao',
        'vinculoPrestacao' => 'vincPrest',
        'tipoPessoaExportador' => 'tpPessoaExport',
        'nifExportador' => 'NIFExport',
        'codigoPaisExportador' => 'cPaisExport',
        'codigoMecanismoApoioFomento' => 'cMecAFComex',
        'numeroEnquadramento' => 'nEnquad',
        'numeroProcesso' => 'nProc',
        'indicadorIncentivo' => 'indIncentivo',
        'descricaoIncentivo' => 'xDescIncentivo',
        'tipoMoeda' => 'tpMoeda',
        'valorServicoMoeda' => 'vServMoeda',
        'mecanismoApoioComexPrestador' => 'mecAFComexP',
        'mecanismoApoioComexTomador' => 'mecAFComexT',
        'movimentacaoTemporariaBens' => 'movTempBens',
        'numeroDeclaracaoImportacao' => 'nDI',
        'numeroRegistroExportacao' => 'nRE',
        'mdic' => 'mdic',
        // leiaute 1.02
        'numeroFatura' => 'nFatura',
        'valorFatura' => 'vFatura',
        'numeroDuimp' => 'nDUIMP',
        'numeroDue' => 'nDUE',
        'numeroContratoCambio' => 'nContCambio',
    ];

    /**
     * Modo de prestação do serviço.
     * 1 - Transfronteiriço
     * 2 - Consumo no Brasil
     * 3 - Movimento Temporário de Pessoas Físicas
     * 4 - Consumo no Exterior
     * 5 - Consumo concomitante no território nacional e exterior (só leiaute 1.02)
     */
    public ?string $modoPrestacao = null;

    /**
     * Vínculo entre as partes no negócio.
     * 1 - Sem vínculo
     * 2 - Com vínculo
     */
    public ?int $vinculoPrestacao = null;

    /**
     * Tipo de pessoa do exportador.
     * 1 - Pessoa Jurídica
     * 2 - Pessoa Física
     */
    public ?string $tipoPessoaExportador = null;

    /**
     * NIF do exportador.
     */
    public ?string $nifExportador = null;

    /**
     * Código do país do exportador.
     */
    public ?string $codigoPaisExportador = null;

    /**
     * Código do mecanismo de apoio/fomento.
     */
    public ?string $codigoMecanismoApoioFomento = null;

    /**
     * Número do enquadramento.
     */
    public ?string $numeroEnquadramento = null;

    /**
     * Número do processo.
     */
    public ?string $numeroProcesso = null;

    /**
     * Indicador de incentivo fiscal.
     * 1 - Sim
     * 2 - Não
     */
    public ?int $indicadorIncentivo = null;

    /**
     * Descrição do incentivo fiscal.
     */
    public ?string $descricaoIncentivo = null;

    /**
     * Código da moeda da transação (ISO 4217).
     */
    public ?string $tipoMoeda = null;

    /**
     * Valor do serviço na moeda estrangeira. Só até o leiaute 1.01 (vServMoeda,
     * removido no 1.02: lá o valor na moeda vai em valorFatura).
     */
    public ?float $valorServicoMoeda = null;

    /**
     * Mecanismo de apoio/fomento ao Comércio Exterior utilizado pelo prestador.
     */
    public ?string $mecanismoApoioComexPrestador = null;

    /**
     * Mecanismo de apoio/fomento ao Comércio Exterior utilizado pelo tomador.
     */
    public ?string $mecanismoApoioComexTomador = null;

    /**
     * Movimentação temporária de bens.
     */
    public ?string $movimentacaoTemporariaBens = null;

    /**
     * Número da Declaração de Importação (DI/DSI/DA/DRI-E) averbada.
     * Só até o leiaute 1.01 (no 1.02: numeroDuimp).
     */
    public ?string $numeroDeclaracaoImportacao = null;

    /**
     * Número do Registro de Exportação (RE) averbado.
     * Só até o leiaute 1.01 (no 1.02: numeroDue).
     */
    public ?string $numeroRegistroExportacao = null;

    /**
     * Compartilhamento de dados com o MDIC.
     * 1 - Sim
     * 2 - Não
     */
    public ?string $mdic = null;

    /**
     * Leiaute 1.02: número da fatura de serviços ou do documento que comprove a
     * transação (Decreto 12.955/2026, art. 74, §1º). Até 20 dígitos.
     */
    public ?string $numeroFatura = null;

    /**
     * Leiaute 1.02: valor total da fatura, na moeda de tipoMoeda.
     */
    public ?float $valorFatura = null;

    /**
     * Leiaute 1.02: número da DUIMP (Declaração Única de Importação), 15 caracteres.
     */
    public ?string $numeroDuimp = null;

    /**
     * Leiaute 1.02: número da DU-E (Declaração Única de Exportação), 14 caracteres.
     */
    public ?string $numeroDue = null;

    /**
     * Leiaute 1.02: número do contrato de câmbio ou do documento que comprove o
     * pagamento. Até 20 dígitos.
     */
    public ?string $numeroContratoCambio = null;
}
