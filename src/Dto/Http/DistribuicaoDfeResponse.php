<?php

namespace Nfse\Dto\Http;

use Nfse\Dto\Dto;

class DistribuicaoDfeResponse extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'tipoAmbiente' => 'tpAmb',
        'versaoAplicativo' => 'verAplic',
        'dataHoraProcessamento' => 'dhProc',
        'ultimoNsu' => 'ultNSU',
        'maiorNsu' => 'maiorNSU',
        'listaNsu' => 'lNSU',
    ];

    public ?string $tipoAmbiente = null;

    public ?string $versaoAplicativo = null;

    public ?string $dataHoraProcessamento = null;

    public ?int $ultimoNsu = null;

    public ?int $maiorNsu = null;

    public array $alertas = [];

    public array $erros = [];

    public array $listaNsu = [];
}
