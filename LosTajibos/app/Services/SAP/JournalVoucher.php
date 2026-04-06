<?php

namespace App\Services\SAP;

use App\Helpers\Responses\TransactionResponse;
use App\Infraestructure\SAP\JournalVoucher\JournalEntry;
use App\Infraestructure\SAP\JournalVoucher\JournalEntryLine;
use App\Repositories\ProviderInvoice\ProviderInvoice;
use App\Infraestructure\SAP\JournalVoucher\JournalVoucher as SAPJournalVoucher;
use Carbon\Carbon;
use App\Helpers\Enums\Enum;

class JournalVoucher
{
    public function save(array $invoices)
    {
        try {
            $ProviderInvoices = ProviderInvoice::getProviderInvoicesForIds($invoices);
            $JournalVoucher = new SAPJournalVoucher();
            $JournalEntry = new JournalEntry();
            $total_payment = 0;
            $companie_names = implode(" - ", $ProviderInvoices->pluck('commercial_name')->toArray());
            $companie_names = substr($companie_names, 0, 45);
            foreach ($ProviderInvoices as $ProviderInvoice) {

                $total_payment += (float) $ProviderInvoice->amount;

                //First object
                $JournalEntryLine = new JournalEntryLine();

                $JournalEntryLine->Debit = round($ProviderInvoice->amount * 0.87, 2);
                $JournalEntryLine->CostingCode = "07";
                $JournalEntryLine->CostingCode2 = "07.04";
                $JournalEntryLine->CostingCode3 = "07.04.01";
                $JournalEntryLine->U_CARDNAME = $ProviderInvoice->commercial_name;
                $JournalEntryLine->U_IMPORTE = $ProviderInvoice->amount;
                $JournalEntryLine->U_FECHAFAC = Carbon::parse($ProviderInvoice->date)->format('Y-m-d');
                $JournalEntryLine->U_NUM_FACT = $ProviderInvoice->invoice_number;
                $JournalEntryLine->U_NUMORDEN = $ProviderInvoice->cuf;
                $JournalEntryLine->U_RUC = $ProviderInvoice->provider_nit;

                $JournalEntry->JournalEntryLines[] = $JournalEntryLine->jsonSerialize();

                //second object
                $JournalEntryLine = new JournalEntryLine();

                $JournalEntryLine->Debit = round($ProviderInvoice->amount * 0.13, 2);
                $JournalEntryLine->Credit = 0;
                $JournalEntryLine->U_CARDNAME = $ProviderInvoice->commercial_name;
                $JournalEntryLine->U_IMPORTE = $ProviderInvoice->amount;
                $JournalEntryLine->U_TIPODOC = "10";
                $JournalEntryLine->U_FECHAFAC = Carbon::parse($ProviderInvoice->date)->format('Y-m-d');
                $JournalEntryLine->U_NUM_FACT = "";
                $JournalEntryLine->U_NUMORDEN = "0";
                $JournalEntryLine->U_RUC = null;

                $JournalEntry->JournalEntryLines[] = $JournalEntryLine->jsonSerialize();
            }

            //final object
            $JournalEntryLine = new JournalEntryLine();

            $JournalEntryLine->Debit = 0;
            $JournalEntryLine->Credit = $total_payment;
            $JournalEntryLine->U_CARDNAME = "Total payments";
            $JournalEntryLine->U_TIPODOC = "10";

            $JournalEntry->JournalEntryLines[] = $JournalEntryLine->jsonSerialize();
            $JournalEntry->Memo = $companie_names;
            $JournalVoucher->JournalEntry = $JournalEntry->jsonSerialize();

            $response_sap = $JournalVoucher->save();
            if ($response_sap->status != Enum::TRANSACTION_RESPONSE['OK']) {
                foreach ($ProviderInvoices as $ProviderInvoice) {
                    $ProviderInvoice->observation = $response_sap->message;
                    $ProviderInvoice->sap_sync_status = 2;
                    ProviderInvoice::updateProviderInvoice($ProviderInvoice->id, array_diff_key($ProviderInvoice->toArray(), ['details' => '']));
                }
                return TransactionResponse::OK("Ups, algo no se procesó correctamente. Verifica las observaciones de las facturas seleccionadas.");
            } else {
                foreach ($ProviderInvoices as $ProviderInvoice) {
                    $ProviderInvoice->observation = $response_sap->message;
                    $ProviderInvoice->sap_sync_status = 1;
                    ProviderInvoice::updateProviderInvoice($ProviderInvoice->id, array_diff_key($ProviderInvoice->toArray(), ['details' => '']));
                }
                return TransactionResponse::OK("Facturas procesadas correctamente.");
            }
        } catch (\Exception $e) {
            return TransactionResponse::ERROR("Error al guardar.", $e);
        }
    }
}