<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class ValorServicoPrestadoData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'valorRecebido' => 'vReceb',
        'valorServico' => 'vServ',
    ];

    /**
     * Valor recebido pelo intermediário.
     * Obrigatório se tpEmit = 3.
     */
    public ?float $valorRecebido = null;

    /**
     * Valor do serviço prestado.
     */
    public ?float $valorServico = null;
}
