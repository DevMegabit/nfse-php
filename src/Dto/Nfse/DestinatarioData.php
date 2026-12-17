<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

/**
 * [TCRTCInfoDest] Destinatário dos serviços, quando não é o próprio tomador
 * (indDest = 1). No leiaute 1.02 fica em infDPS, logo após toma.
 */
class DestinatarioData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'cnpj' => 'CNPJ',
        'cpf' => 'CPF',
        'nif' => 'NIF',
        'codigoNaoNif' => 'cNaoNIF',
        'nome' => 'xNome',
        'endereco' => 'end',
        'telefone' => 'fone',
        'email' => 'email',
    ];

    public ?string $cnpj = null;

    public ?string $cpf = null;

    /**
     * NIF (Número de Identificação Fiscal) do destinatário no exterior.
     */
    public ?string $nif = null;

    /**
     * Motivo da não informação do NIF.
     */
    public ?string $codigoNaoNif = null;

    public ?string $nome = null;

    public ?EnderecoData $endereco = null;

    public ?string $telefone = null;

    public ?string $email = null;
}
