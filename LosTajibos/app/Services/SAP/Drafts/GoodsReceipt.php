<?php

namespace App\Services\SAP\Drafts;

use App\Helpers\Enums\Enum;
use App\Helpers\Responses\TransactionResponse;
use App\Infraestructure\SAP\BusinessPartner;
use App\Helpers\Excel\Excel;
use App\Infraestructure\SAP\Drafts\GoodsReceipt\DocumentLine;
use App\Repositories\ProviderInvoice\ProviderInvoice;
use App\Infraestructure\SAP\Drafts\GoodsReceipt\GoodsReceipt as SAPGoodsReceipt;
use App\Repositories\HomologationRepository;
use Carbon\Carbon;

class GoodsReceipt
{
    public function save($invoices_ids)
    {
        try {
            // Obtiene el Excel con los datos para homologar y las facturas por IDs
            $homologationData = HomologationRepository::getHomologatedProducts();
            $ProviderInvoices = ProviderInvoice::getProviderInvoicesForIds($invoices_ids);
            $InvoiceFaileds = [];
            $businessPartnerClass = new BusinessPartner();

            foreach ($ProviderInvoices as $ProviderInvoice) {
                $InvoiceFailed = false;
                $NonHomologatedProducts = [];

                // Verifica si el socio de negocio existe
                $rBusinessPartner = $businessPartnerClass->getCardCodeByFederalTaxID($ProviderInvoice->provider_nit);
                if ($rBusinessPartner->status != Enum::TRANSACTION_RESPONSE["OK"]) {
                    $ProviderInvoice->observation = $rBusinessPartner->message;
                    $ProviderInvoice->sap_sync_status = 2;
                    ProviderInvoice::updateProviderInvoice($ProviderInvoice->id, array_diff_key($ProviderInvoice->toArray(), ['details' => '']));
                    $InvoiceFaileds[] = $ProviderInvoice->invoice_number;
                    continue;
                }

                // Crea el objeto GoodsReceipt
                $cardCode = $rBusinessPartner->data->CardCode;
                $GoodsReceipt = new SAPGoodsReceipt();
                $GoodsReceipt->CardCode = $cardCode;
                $GoodsReceipt->NumAtCard = $ProviderInvoice->invoice_number;
                $GoodsReceipt->DocDate = Carbon::parse($ProviderInvoice->date)->format('Y-m-d');
                $GoodsReceipt->U_NIT = $ProviderInvoice->provider_nit;
                $GoodsReceipt->U_RAZSOC = $ProviderInvoice->commercial_name;
                $GoodsReceipt->U_NROAUTOR = $ProviderInvoice->cuf;

                // Procesa los detalles y verifica homologaciones
                foreach ($ProviderInvoice->details as $detail) {
                    $homologationItems = array_values(array_filter(
                        $homologationData,
                        fn($producto) =>
                        $producto['provider_nit'] == $ProviderInvoice->provider_nit &&
                            $producto['provider_sku'] == $detail->code
                    ));
                    // Si no existe homologación, se almacena el SKU y sigue verificando
                    if (count($homologationItems) == 0) {
                        $NonHomologatedProducts[] = $detail->code;
                        $InvoiceFailed = true;
                        continue;
                    }

                    // Agrega el producto homologado al documento SAP
                    $DocumentLine = new DocumentLine();
                    $DocumentLine->ItemCode = $homologationItems[0]['sap_sku'];
                    $DocumentLine->Quantity = $detail->quantity;
                    $DocumentLine->PriceAfterVAT = $detail->sub_total;
                    $GoodsReceipt->DocumentLines[] = $DocumentLine->jsonSerialize();
                }

                // Si hay productos no homologados, actualiza la factura y pasa a la siguiente
                if ($InvoiceFailed) {
                    $ProviderInvoice->observation = "Productos no homologados: " . implode(", ", $NonHomologatedProducts);
                    $ProviderInvoice->sap_sync_status = 2;
                    ProviderInvoice::updateProviderInvoice($ProviderInvoice->id, array_diff_key($ProviderInvoice->toArray(), ['details' => '']));
                    $InvoiceFaileds[] = $ProviderInvoice->invoice_number;
                    continue;
                }

                // Guarda en SAP
                $responseSave = $GoodsReceipt->save();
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