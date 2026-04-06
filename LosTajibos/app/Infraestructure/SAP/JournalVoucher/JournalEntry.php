<?php

namespace App\Infraestructure\SAP\JournalVoucher;

use App\Infraestructure\SAP\BaseSAP;
use App\Helpers\Responses\TransactionResponse;
use Carbon\Carbon;

class JournalEntry extends BaseSAP  implements \JsonSerializable
{
    public string $ReferenceDate;
    public string $Memo = "Asiento preliminar por sincronización";
    public array $JournalEntryLines = [];

    public function __construct($token = "")
    {
        parent::__construct($token);
        $this->ReferenceDate = Carbon::now()->format('Y-m-d');
    }
    public function jsonSerialize(): array
    {
        return get_object_vars($this);
    }
}