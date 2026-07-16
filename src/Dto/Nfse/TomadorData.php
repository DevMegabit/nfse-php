<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class TomadorData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'cpf' => 'CPF',
        'cnpj' => 'CNPJ',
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
     * CPF do tomador.
     * Obrigatório se pessoa física.
     */
    public ?string $cpf = null;

    /**
     * CNPJ do tomador.
     * Obrigatório se pessoa jurídica.
     */
    public ?string $cnpj = null;

    /**
     * Número de Identificação Fiscal (NIF) do tomador.
     * Não permitido se tpEmit=2.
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
     * Inscrição Municipal do tomador.
     */
    public ?string $inscricaoMunicipal = null;

    /**
     * Razão Social ou Nome do tomador.
     */
    public ?string $nome = null;

    /**
     * Endereço do tomador.
     */
    public ?EnderecoData $endereco = null;

    /**
     * Telefone do tomador.
     */
    public ?string $telefone = null;

    /**
     * Email do tomador.
     */
    public ?string $email = null;
}
