<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class LocalPrestacaoData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'codigoLocalPrestacao' => 'cLocPrestacao',
        'codigoPaisPrestacao' => 'cPaisPrestacao',
    ];

    /**
     * Código do município onde o serviço foi prestado (IBGE).
     * Utilizar 0000000 para "Águas Marítimas".
     */
    public ?string $codigoLocalPrestacao = null;

    /**
     * Código do país onde o serviço foi prestado (ISO2).
     * Obrigatório se o serviço for prestado no exterior.
     */
    public ?string $codigoPaisPrestacao = null;
}
