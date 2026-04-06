<?php

namespace App\Infraestructure\SAP\Drafts\VendorInvoice;

class DocumentLine implements \JsonSerializable
{
    public string $AccountCode = "_SYS00000000204";
    public string $ItemDescription = "";
    public float $GrossPrice;
    public ?string $VatGroup = "IVA";
    public string $CostingCode;
    public string $CostingCode2;
    public string $CostingCode3;

    public function jsonSerialize(): array
    {
        return get_object_vars($this);
    }
}