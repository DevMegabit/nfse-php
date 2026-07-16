<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class IntermediarioData extends Dto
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
        'endereco' => 'end',
        'telefone' => 'fone',
        'email' => 'email',
    ];

    /**
     * CNPJ do intermediário.
     * Obrigatório se pessoa jurídica.
     */
    public ?string $cnpj = null;

    /**
     * CPF do intermediário.
     * Obrigatório se pessoa física.
     */
    public ?string $cpf = null;

    /**
     * Número de Identificação Fiscal (NIF) do intermediário.
     * Não permitido se tpEmit=3.
     */
    public ?string $nif = null;

    /**
     * Código do motivo de não informar o NIF.
     */
    public ?string $codigoNaoNif = null;

    /**
     * Cadastro de Atividade Econômica da Pessoa Física.
     */
    public ?string $caepf = null;

    /**
     * Inscrição Municipal do intermediário.
     */
    public ?string $inscricaoMunicipal = null;

    /**
     * Razão Social ou Nome do intermediário.
     */
    public ?string $nome = null;

    /**
     * Endereço do intermediário.
     */
    public ?EnderecoData $endereco = null;

    /**
     * Telefone do intermediário.
     */
    public ?string $telefone = null;

    /**
     * Email do intermediário.
     */
    public ?string $email = null;
}
