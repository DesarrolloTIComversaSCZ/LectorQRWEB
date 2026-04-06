<?php

namespace App\Services\SAP\Drafts;

use App\Helpers\Enums\Enum;
use App\Helpers\Responses\TransactionResponse;
use App\Infraestructure\SAP\BusinessPartner;
use App\Helpers\Excel\Excel;
use App\Infraestructure\SAP\Drafts\VendorInvoice\DocumentLine;
use App\Repositories\ProviderInvoice\ProviderInvoice;
use App\Infraestructure\SAP\Drafts\VendorInvoice\VendorInvoice as SAPVendorInvoice;
use Carbon\Carbon;

class VendorInvoice
{
    public function save($invoices_ids)
    {
        try {
            // Obtiene las facturas por IDs

            $ProviderInvoices = ProviderInvoice::getProviderInvoicesForIds($invoices_ids);
            $InvoiceFaileds = [];
            $businessPartnerClass = new BusinessPartner();
            foreach ($ProviderInvoices as $ProviderInvoice) {

                // Verifica si el socio de negocio existe
                $rBusinessPartner = $businessPartnerClass->getCardCodeByFederalTaxID($ProviderInvoice->provider_nit);
                if ($rBusinessPartner->status != 1) {
                    $ProviderInvoice->observation = $rBusinessPartner->message;
                    $ProviderInvoice->sap_sync_status = 2;
                    ProviderInvoice::updateProviderInvoice($ProviderInvoice->id, array_diff_key($ProviderInvoice->toArray(), ['details' => '']));
                    $InvoiceFaileds[] = $ProviderInvoice->invoice_number;
                    continue;
                }

                // Crea el objeto VendorInvoice
                $cardCode = $rBusinessPartner->data->CardCode;
                $VendorInvoice = new SAPVendorInvoice();
                $VendorInvoice->CardCode = $cardCode;
                $VendorInvoice->NumAtCard = $ProviderInvoice->invoice_number;
                $VendorInvoice->DocDate = Carbon::parse($ProviderInvoice->date)->format('Y-m-d');
                $VendorInvoice->U_NIT = $ProviderInvoice->provider_nit;
                $VendorInvoice->U_RAZSOC = $ProviderInvoice->commercial_name;
                $VendorInvoice->U_NROAUTOR = $ProviderInvoice->cuf;
                // Procesa los detalles
                foreach ($ProviderInvoice->details as $detail) {
                    // Agrega el producto al documento SAP
                    $DocumentLine = new DocumentLine();
                    $DocumentLine->ItemDescription = $detail->description;
                    $DocumentLine->GrossPrice = $detail->sub_total;
                    $VendorInvoice->DocumentLines[] = $DocumentLine->jsonSerialize();
                }

                // Guarda en SAP
                $responseSave = $VendorInvoice->save();
                if ($responseSave->status != Enum::TRANSACTION_RESPONSE["OK"]) {
                    $ProviderInvoice->observation = $responseSave->message;
                    $ProviderInvoice->sap_sync_status = 2;
                    ProviderInvoice::updateProviderInvoice($ProviderInvoice->id, array_diff_key($ProviderInvoice->toArray(), ['details' => '']));
                    $InvoiceFaileds[] = $ProviderInvoice->invoice_number;
                    continue;
                }

                // Si se procesó correctamente, limpia observaciones y marca como sincronizada
                ProviderInvoice::updateProviderInvoice($ProviderInvoice->id, ['observation' => '', 'sap_sync_status' => 1]);
            }

            // Retorna un mensaje según los resultados
            if (count($InvoiceFaileds) > 0) {
                return TransactionResponse::WARNING("Algunas facturas no fueron procesadas: " . implode(", ", $InvoiceFaileds));
            }

            return TransactionResponse::OK("Facturas procesadas correctamente.");
        } catch (\Exception $e) {
            return TransactionResponse::ERROR("Error al guardar.", $e);
        }
    }
}