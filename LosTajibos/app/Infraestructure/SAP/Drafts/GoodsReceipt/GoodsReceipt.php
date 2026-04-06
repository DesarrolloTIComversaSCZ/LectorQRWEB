<?php

namespace App\Infraestructure\SAP\Drafts\GoodsReceipt;

use App\Infraestructure\SAP\BaseSAP;
use App\Helpers\Responses\TransactionResponse;

class GoodsReceipt extends BaseSAP  implements \JsonSerializable
{
    public string $DocType = "dDocument_Items";
    public int $DocObjectCode = 20;
    public string $CardCode = "";
    public string $NumAtCard;
    public string $DocDate;
    public ?int  $Series = null;
    public string $U_TIPODOC = "1";
    public string $U_NIT;
    public string $U_RAZSOC;
    public string $U_NROAUTOR;
    public $DocumentLines = [];

    public function __construct($token = "")
    {
        parent::__construct($token);
    }

    public function jsonSerialize(): array
    {
        return get_object_vars($this);
    }

    public function addDocumentLine(DocumentLine $line)
    {
        $this->DocumentLines[] = $line->jsonSerialize();
    }

    public function save()
    {
        try {
            $response = $this->post("Drafts", $this->jsonSerialize());
            return TransactionResponse::OK("Good Receipt creado satisfactoriamente en SAP", $response);
        } catch (\Exception $e) {
            return TransactionResponse::ERROR("Error al crear el Goods Receipt: ".$e->getMessage(), $e);
        }
    }
}