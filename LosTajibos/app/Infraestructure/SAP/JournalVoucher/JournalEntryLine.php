<?php

namespace App\Infraestructure\SAP\JournalVoucher;

use App\Infraestructure\SAP\BaseSAP;
use App\Helpers\Responses\TransactionResponse;
use Carbon\Carbon;

class JournalEntryLine extends BaseSAP  implements \JsonSerializable
{
    public string $AccountCode = "_SYS00000000485";
    public float $Debit = 0;
    public float $Credit = 0;
    public string $LineMemo = "Descripcion del Servicio";
    public ?string $CostingCode = "";
    public ?string $CostingCode2 = "";
    public ?string $CostingCode3 = "";
    public string $U_CARDNAME = "";
    public float $U_IMPORTE = 0.0;
    public string $U_TIPODOC = "1";
    public ?string $U_FECHAFAC = null;
    public string $U_NUM_FACT = "0";
    public string $U_NUMORDEN = "0";
    public ?string $U_RUC = null;

    public function __construct($token = "")
    {
        parent::__construct($token);
    }
    public function jsonSerialize(): array
    {
        return get_object_vars($this);
    }
}