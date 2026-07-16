<?php

namespace Nfse\Dto\Nfse;

use Nfse\Dto\Dto;

class InfoComplData extends Dto
{
    /**
     * Mapeamento propriedade => chave original no XML/JSON.
     * (substitui os antigos atributos #[MapFrom] do PHP 8)
     *
     * @var array<string, string>
     */
    protected static array $mapFrom = [
        'idDocumentoTecnico' => 'idDocTec',
        'documentoReferencia' => 'docRef',
        'informacoesComplementares' => 'xInfComp',
    ];

    /**
     * Oc. 0-1
     * Tam 1-40
     * Identificador do documento técnico.
     * Identificador de Documento de Responsabilidade Técnica:
     * ART, RRT, DRT, Outros.
     */
    public ?string $idDocumentoTecnico = null;

    /**
     * Oc. 0-1
     * Tam 255
     * Chave da nota, número identificador da nota, número do contrato ou outro
     * identificador de documento emitido pelo prestador de serviços, que subsidia a
     * emissão dessa nota pelo tomador do serviço ou intermediário (preenchimento obrigatório
     * caso a nota esteja sendo emitida pelo Tomador ou intermediário do serviço).
     */
    public ?string $documentoReferencia = null;

    /**
     * Oc. 0-1
     * Tam 255
     * Campo livre para preenchimento pelo contribuinte.
     */
    public ?string $informacoesComplementares = null;
}
