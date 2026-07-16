<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class ServicoData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'localPrestacao' => 'locPrest',
        'codigoServico' => 'cServ',
        'comercioExterior' => 'comExt',
        'obra' => 'obra',
        'atividadeEvento' => 'atvEvento',
        'informacaoComplemento' => 'infoCompl',
    ];

    /**
     * Local da prestação do serviço.
     */
    public ?LocalPrestacaoData $localPrestacao = null;

    /**
     * Código do serviço prestado.
     */
    public ?CodigoServicoData $codigoServico = null;

    /**
     * Informações de comércio exterior.
     */
    public ?ComercioExteriorData $comercioExterior = null;

    /**
     * Informações da obra.
     */
    public ?ObraData $obra = null;

    /**
     * Informações de atividade/evento.
     */
    public ?AtividadeEventoData $atividadeEvento = null;

    /**
     * Informações complementares do serviço.
     */
    public ?InfoComplData $informacaoComplemento = null;
}
