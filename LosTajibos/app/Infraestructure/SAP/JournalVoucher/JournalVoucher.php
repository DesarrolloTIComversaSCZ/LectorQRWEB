<?php

namespace App\Infraestructure\SAP\JournalVoucher;

use App\Infraestructure\SAP\BaseSAP;
use App\Helpers\Responses\TransactionResponse;

class JournalVoucher extends BaseSAP  implements \JsonSerializable
{
    public $JournalEntry;
    public function __construct($token = "")
    {
        parent::__construct($token);
        $this->JournalEntry = new JournalEntry();
    }
    public function jsonSerialize(): array
    {
        return get_object_vars($this);
    }
    public function save()
    {
        try {
            $response = $this->post("JournalVouchersService_Add", ["JournalVoucher" => $this->jsonSerialize()]);
            return TransactionResponse::OK("Journal Voucher creado satisfactoriamente en SAP", $response);
        } catch (\Exception $e) {
            return TransactionResponse::ERROR("Error al crear el Journal Voucher", $e);
        }
    }
}