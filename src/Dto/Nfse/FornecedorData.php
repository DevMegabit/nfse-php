<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class FornecedorData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'cnpj' => 'CNPJ',
        'cpf' => 'CPF',
        'nif' => 'NIF',
        'codigoNaoNif' => 'cNaoNIF',
        'caepf' => 'CAEPF',
        'inscricaoMunicipal' => 'IM',
        'nome' => 'xNome',
        'endereco' => 'endFornec',
        'telefone' => 'fone',
        'email' => 'email',
    ];

    /**
     * CNPJ do fornecedor.
     */
    public ?string $cnpj = null;

    /**
     * CPF do fornecedor.
     */
    public ?string $cpf = null;

    /**
     * NIF do fornecedor.
     */
    public ?string $nif = null;

    /**
     * Código do motivo de não informar o NIF.
     */
    public ?string $codigoNaoNif = null;

    /**
     * CAEPF do fornecedor.
     */
    public ?string $caepf = null;

    /**
     * Inscrição Municipal do fornecedor.
     */
    public ?string $inscricaoMunicipal = null;

    /**
     * Razão Social ou Nome do fornecedor.
     */
    public ?string $nome = null;

    /**
     * Endereço do fornecedor.
     */
    public ?EnderecoData $endereco = null;

    /**
     * Telefone do fornecedor.
     */
    public ?string $telefone = null;

    /**
     * Email do fornecedor.
     */
    public ?string $email = null;
}
