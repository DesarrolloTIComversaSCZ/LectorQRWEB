<?php

namespace App\Http\Controllers\SAP;

use App\DTOs\SAP\JournalVoucher\JournalVoucher as dJournalVoucher;
use App\Http\Controllers\Controller;
use App\Services\SAP\JournalVoucher;

class SAPController extends Controller
{
    public function JournalVoucherStore()
    {
        return (new JournalVoucher())->store([]);
    }
    public function test(){
        
    }
}