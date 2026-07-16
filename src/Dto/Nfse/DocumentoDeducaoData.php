<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class DocumentoDeducaoData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'chaveNfse' => 'chNFSe',
        'chaveNfe' => 'chNFe',
        'tipoDeducaoReducao' => 'tpDedRed',
        'descricaoOutrasDeducoes' => 'xDescOutDed',
        'dataEmissaoDocumento' => 'dEmiDoc',
        'valorDedutivelRedutivel' => 'vDedutivelRedutivel',
        'valorDeducaoReducao' => 'vDeducaoReducao',
        'fornecedor' => 'fornec',
    ];

    /**
     * Chave de NFS-e.
     */
    public ?string $chaveNfse = null;

    /**
     * Chave de NF-e.
     */
    public ?string $chaveNfe = null;

    /**
     * Tipo de dedução/redução.
     */
    public ?string $tipoDeducaoReducao = null;

    /**
     * Descrição de outras deduções.
     */
    public ?string $descricaoOutrasDeducoes = null;

    /**
     * Data de emissão do documento.
     */
    public ?string $dataEmissaoDocumento = null;

    /**
     * Valor dedutível/redutível.
     */
    public ?float $valorDedutivelRedutivel = null;

    /**
     * Valor de dedução/redução.
     */
    public ?float $valorDeducaoReducao = null;

    /**
     * Informações do fornecedor.
     */
    public ?FornecedorData $fornecedor = null;
}
