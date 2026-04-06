<?php

namespace App\Infraestructure\SAP\Drafts\GoodsReceipt;

class DocumentLine implements \JsonSerializable
{
    public string $ItemCode = "";
    public float $Quantity = 0;
    public float $PriceAfterVAT = 0;
    public ?string $VatGroup = "IVA";
    public ?string $WarehouseCode = "01";
    public ?string $U_UNEGOCIO = null;
    public ?string $U_CC = null;
    public ?string $U_SEG = null;

    public function jsonSerialize(): array
    {
        return get_object_vars($this);
    }
}