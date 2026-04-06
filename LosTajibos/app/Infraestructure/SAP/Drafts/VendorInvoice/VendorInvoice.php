<?php

namespace App\Infraestructure\SAP\Drafts\VendorInvoice;

use App\Infraestructure\SAP\BaseSAP;
use App\Helpers\Responses\TransactionResponse;

class VendorInvoice extends BaseSAP  implements \JsonSerializable
{
    public string $DocType = "dDocument_Service";
    public int $DocObjectCode = 18;
    public string $CardCode = "";
    public string $NumAtCard;
    public string $DocDate;
    public ?int  $Series = null;
    public string $U_TIPODOC = "1";
    public int $U_NIT;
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
            return TransactionResponse::OK("Vendor Invoice creado satisfactoriamente en SAP", $response);
        } catch (\Exception $e) {
            return TransactionResponse::ERROR("Error al crear la Vendor Invoice ".$e->getMessage(), $e);
        }
    }
}