<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class PrestadorData extends Dto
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
        'regimeTributario' => 'regTrib',
    ];

    /**
     * CNPJ do prestador.
     * Obrigatório se não for pessoa física.
     */
    public ?string $cnpj = null;

    /**
     * CPF do prestador.
     * Obrigatório se pessoa física.
     */
    public ?string $cpf = null;

    /**
     * Número de Identificação Fiscal (NIF) do prestador.
     * Não permitido se tpEmit=1.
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
     * Inscrição Municipal do prestador.
     */
    public ?string $inscricaoMunicipal = null;

    /**
     * Razão Social ou Nome do prestador.
     */
    public ?string $nome = null;

    /**
     * Endereço do prestador.
     */
    public ?EnderecoData $endereco = null;

    /**
     * Telefone do prestador.
     */
    public ?string $telefone = null;

    /**
     * Email do prestador.
     */
    public ?string $email = null;

    /**
     * Regime tributário do prestador.
     */
    public ?RegimeTributarioData $regimeTributario = null;
}
