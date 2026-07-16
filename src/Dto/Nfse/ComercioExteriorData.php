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
    ];

    /**
     * Modo de prestação do serviço.
     * 1 - Transfronteiriço
     * 2 - Consumo no Brasil
     * 3 - Presença Comercial no Exterior
     * 4 - Movimento Temporário de Pessoas Físicas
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
     * Valor do serviço na moeda estrangeira.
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
     */
    public ?string $numeroDeclaracaoImportacao = null;

    /**
     * Número do Registro de Exportação (RE) averbado.
     */
    public ?string $numeroRegistroExportacao = null;

    /**
     * Compartilhamento de dados com o MDIC.
     * 1 - Sim
     * 2 - Não
     */
    public ?string $mdic = null;
}
