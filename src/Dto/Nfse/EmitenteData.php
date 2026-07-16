<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class EmitenteData extends Dto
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
        'inscricaoMunicipal' => 'IM',
        'nome' => 'xNome',
        'nomeFantasia' => 'xFant',
        'endereco' => 'enderNac',
        'telefone' => 'fone',
        'email' => 'email',
    ];

    /**
     * CNPJ do emitente.
     */
    public ?string $cnpj = null;

    /**
     * CPF do emitente.
     */
    public ?string $cpf = null;

    /**
     * Inscrição Municipal do emitente.
     */
    public ?string $inscricaoMunicipal = null;

    /**
     * Razão Social ou Nome do emitente.
     */
    public ?string $nome = null;

    /**
     * Nome Fantasia do emitente.
     */
    public ?string $nomeFantasia = null;

    /**
     * Endereço do emitente.
     */
    public ?EnderecoEmitenteData $endereco = null;

    /**
     * Telefone do emitente.
     */
    public ?string $telefone = null;

    /**
     * Email do emitente.
     */
    public ?string $email = null;
}
