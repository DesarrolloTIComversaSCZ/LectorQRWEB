<?php

namespace App\Services\Invoices;

use App\Helpers\HandlerTable;
use App\Helpers\Responses\TransactionResponse;
use App\Services\SAP\Drafts\GoodsReceipt;
use App\Models\ProviderInvoice as ModelsProviderInvoice;
use Illuminate\Support\Facades\DB;
use App\Repositories\ProviderInvoice\ProviderInvoice as ProviderInvoiceRepositorie;
use App\Services\SAP\Drafts\VendorInvoice;
use App\Helpers\Enums\Enum;
use App\Services\SAP\JournalVoucher;
use Carbon\Carbon;
class ProviderInvoice
{
    public function getInvoices()
    {
        $ProviderInvoices = DB::table('provider_invoices')
            ->join('users as creator', 'creator.id', '=', 'provider_invoices.created_by')
            ->leftJoin('users as updator', 'updator.id', '=', 'provider_invoices.updated_by')
            ->select(
                'provider_invoices.*', 
                'creator.email as user_creator',
                'updator.email as user_updator'
            )
            ->where('provider_invoices.sap_sync_status', "!=",1)
            ->where('provider_invoices.status', 1)
            ->orderBy('provider_invoices.created_at', 'desc')
            ->get();

        if ($ProviderInvoices->isEmpty()) {
            return HandlerTable::GET_HEADERS('provider_invoices');
        }

        $list_invoices = [];
        foreach ($ProviderInvoices as $invoice) {
            $new_invoice = [
                "id" => $invoice->id,
                "nro" => $invoice->invoice_number,
                "nit" => $invoice->provider_nit,
                "razon_social" => $invoice->commercial_name,
                "total" => "Bs. ". $invoice->amount,
                "fecha_factura" => $invoice->date,
                "creado_en" => $invoice->created_at,
                "actualizado_en" => $invoice->updated_at,
                "observaciones" => $invoice->observation,
                "sync_sap" => $invoice->sap_sync_status
            ];
            
            if(Auth()->user()->role->id == 1 || Auth()->user()->role->id == 2) {
                $new_invoice["creado_por"] = $invoice->user_creator;
                $new_invoice["actualizado_por"] = $invoice->user_updator ?? 'N/A';
            }
            
            $list_invoices[] = $new_invoice;
        }

        return $list_invoices;
    }
    public function getInvoicesSynchronized()
    {
        $ProviderInvoices = DB::table('provider_invoices')
            ->join('users as creator', 'creator.id', '=', 'provider_invoices.created_by')
            ->leftJoin('users as updator', 'updator.id', '=', 'provider_invoices.updated_by')
            ->select(
                'provider_invoices.*', 
                'creator.email as user_creator',
                'updator.email as user_updator'
            )
            ->where('provider_invoices.sap_sync_status', 1)
            ->where('provider_invoices.status', 1)
            ->orderBy('provider_invoices.created_at', 'desc')
            ->get();

        if ($ProviderInvoices->isEmpty()) {
            return HandlerTable::GET_HEADERS('provider_invoices');
        }

        $list_invoices = [];
        foreach ($ProviderInvoices as $invoice) {
            $new_invoice = [
                "id" => $invoice->id,
                "nro" => $invoice->invoice_number,
                "nit" => $invoice->provider_nit,
                "razon_social" => $invoice->commercial_name,
                "total" => "Bs. ". $invoice->amount,
                "fecha" => $invoice->date,
                "creado_en" => $invoice->created_at,
                "actualizado_en" => $invoice->updated_at,
                "sync_sap" => $invoice->sap_sync_status
            ];
            
            if(Auth()->user()->role->id == 1 || Auth()->user()->role->id == 2) {
                $new_invoice["creado_por"] = $invoice->user_creator;
                $new_invoice["actualizado_por"] = $invoice->user_updator ?? 'N/A';
            }
            
            $list_invoices[] = $new_invoice;
        }

        return $list_invoices;
    }
    public function getInvoicesFailed()
    {
        $ProviderInvoices = DB::table('provider_invoices')
            ->join('users as creator', 'creator.id', '=', 'provider_invoices.created_by')
            ->leftJoin('users as updator', 'updator.id', '=', 'provider_invoices.updated_by')
            ->select(
                'provider_invoices.*', 
                'creator.email as user_creator',
                'updator.email as user_updator'
            )
            ->where('provider_invoices.status', 0)
            ->orderBy('provider_invoices.created_at', 'desc')
            ->get();

        if ($ProviderInvoices->isEmpty()) {
            return HandlerTable::GET_HEADERS('provider_invoices');
        }
        $list_invoices = [];
        foreach ($ProviderInvoices as $invoice) {
            $new_invoice = [
                "id" => $invoice->id,
                "nro" => $invoice->invoice_number,
                "nit" => $invoice->provider_nit,
                "razon_social" => $invoice->commercial_name,
                "total" => "Bs. ". $invoice->amount,
                "fecha" => $invoice->date,
                "creado_en" => $invoice->created_at,
                "actualizado_en" => $invoice->updated_at,
                "observacion" => $invoice->observation,
                "sync_sap" => $invoice->sap_sync_status
            ];
            
            if(Auth()->user()->role->id == 1 || Auth()->user()->role->id == 2) {
                $new_invoice["creado_por"] = $invoice->user_creator;
                $new_invoice["actualizado_por"] = $invoice->user_updator ?? 'N/A';
            }
            $list_invoices[] = $new_invoice;
        }
        return $list_invoices;
    }
    public function getSincronizationMetrics()
    {
        // Definimos los últimos tres meses (inclusivo)
        $months = [
            Carbon::now()->subMonths(2)->startOfMonth(),
            Carbon::now()->subMonths(1)->startOfMonth(),
            Carbon::now()->startOfMonth(),               
        ];

        // Inicializamos la estructura de salida
        $result = [
            'bienes' => [],
            'servicios' => [],
            'asientos' => []
        ];

        foreach ($months as $monthStart) {
            $monthName = ucfirst($monthStart->translatedFormat('F'));
            $monthEnd = $monthStart->copy()->endOfMonth();

            $rows = DB::table('provider_invoices')
                ->select(
                    'type',
                    DB::raw("
                        CASE 
                            WHEN sap_sync_status = 1 THEN 'sincronizadas'
                            WHEN sap_sync_status = 2 THEN 'erroneas'
                            ELSE 'pendientes'
                        END AS estado
                    "),
                    DB::raw('COUNT(*) as cantidad')
                )
                ->whereBetween('date', [$monthStart, $monthEnd])
                ->where('status', '1') // solo activas
                ->groupBy('type', 'estado')
                ->get();

            // Inicializar acumuladores por tipo
            $grouped = [
                1 => ['sincronizadas' => 0, 'pendientes' => 0, 'erroneas' => 0],
                2 => ['sincronizadas' => 0, 'pendientes' => 0, 'erroneas' => 0],
                3 => ['sincronizadas' => 0, 'pendientes' => 0, 'erroneas' => 0]
            ];

            // Llenar los datos por estado
            foreach ($rows as $row) {
                $grouped[$row->type][$row->estado] = $row->cantidad;
            }

            // Asignar al resultado
            $result['bienes'][$monthName] = $grouped[1];
            $result['servicios'][$monthName] = $grouped[2];
            $result['asientos'][$monthName] = $grouped[3];
        }

        return $result;
    }
    public function getTotalSincronizationMetrics()
    {
        // Consulta agrupada por estado de sincronización (sin importar el tipo ni la fecha)
        $rows = DB::table('provider_invoices')
            ->select(
                DB::raw("
                    CASE 
                        WHEN sap_sync_status = 1 THEN 'success'
                        WHEN sap_sync_status = 2 THEN 'errors'
                        ELSE 'pending'
                    END AS estado
                "),
                DB::raw('COUNT(*) as cantidad')
            )
            ->where('status', '1') // solo activas
            ->groupBy('estado')
            ->get();

        // Inicializamos la estructura con ceros
        $result = [
            'success' => 0,
            'pending' => 0,
            'errors' => 0
        ];

        // Recorremos y sumamos
        foreach ($rows as $row) {
            $result[$row->estado] = $row->cantidad;
        }

        return $result;
    }

    public function getInvoiceFromSiat($request)
    {
        if (!isset($request->url)) {
            return ["status" => TransactionResponse::WARNING("El campo 'url' es un parametro requerido")];
        }
        $url =  $this->ensureUrlHasTEquals2($request->url);  
        if (!$this->is_valid_url($url)) {
            return ["status" => TransactionResponse::WARNING("El campo 'url' esta mal formado, debe ingresar una url de factura válida.")];
        }
        return (new InvoiceSiat($url, $request->invoice_type))->readPDFWithPython();
    }
    public function getInvoiceById($id)
    {
        try {
            $invoice = ModelsProviderInvoice::with('details')->find($id);
            if (!$invoice) {
                return TransactionResponse::WARNING("La factura no existe en la base de datos.");
            }
            $newInvoice = [
                "id" => $invoice->id,
                "cuf" => $invoice->cuf,
                "invoice_number" => $invoice->invoice_number,
                "nit" => $invoice->provider_nit,
                "company_name" => $invoice->commercial_name,
                "datetime" => $invoice->date,
                "total" => $invoice->amount,
                'status' => $invoice->status == 1 ? "VALIDA" : "ANULADA",
                "details" => []
            ];
            foreach ($invoice->details as $detail) {
                $newDetail = [
                    "Codigo" => $detail->code,
                    "Cantidad" => $detail->quantity,
                    "um" => $detail->um,
                    "Descripcion" => $detail->description,
                    "Precio_Unitario" => $detail->unit_price,
                    "Desscuento" => $detail->discount,
                    "SubTotal" => $detail->sub_total
                ];
                array_push($newInvoice['details'], $newDetail);
            }
            return TransactionResponse::OK("Datos obtenidos", $newInvoice);
        } catch (\Exception $e) {
            return TransactionResponse::ERROR($e->getMessage(), $e);
        }
    }
    public function syncToSAP(array $invoice_ids)
    {
        try {
            $providersInvoices = ProviderInvoiceRepositorie::getProviderInvoicesForIds($invoice_ids);

            $groupedInvoices = $providersInvoices->groupBy('type');

            $GoodsReceipts = $groupedInvoices->get(1, collect())->pluck('id')->toArray();
            $VendorInvoices = $groupedInvoices->get(2, collect())->pluck('id')->toArray();
            $JournalEntries = $groupedInvoices->get(3, collect())->pluck('id')->toArray();
            $responseGoodsReceipts = TransactionResponse::OK("Ninguna factura era de tipo 'Goods Receipt'");
            $responseVendorInvoices = TransactionResponse::OK("Ninguna factura era de tipo 'Vendor Invoice'");
            $responseJournalVoucher = TransactionResponse::OK("Ninguna factura era de tipo 'Journal Voucher'");

            if (count($GoodsReceipts) > 0) {
                $responseGoodsReceipts = (new GoodsReceipt())->save($GoodsReceipts);
            }
            if (count($VendorInvoices) > 0) {
                $responseVendorInvoices = (new VendorInvoice())->save($VendorInvoices);
            }
            if (count($JournalEntries) > 0) {
                return (new JournalVoucher())->save($JournalEntries);
            }

            if (
                $responseGoodsReceipts->status != Enum::TRANSACTION_RESPONSE['OK']
                || $responseVendorInvoices->status != Enum::TRANSACTION_RESPONSE['OK']
            ) {
                return TransactionResponse::WARNING(
                    "Algunas facturas tuvieron problemas. Por favor verifique las observaciones en los registros",
                    [
                        "GoodsReceipt" => $responseGoodsReceipts->message,
                        "VendorInvoice" => $responseVendorInvoices->message
                    ]
                );
            }

            return TransactionResponse::OK("Todas las facturas de procesaron correctamente");
        } catch (\Exception $e) {
            return TransactionResponse::ERROR("Algo salió terriblemente mal", $e);
        }
    }
    public function destroy($id)
    {
        ProviderInvoiceRepositorie::destroyInvoice($id);
        return TransactionResponse::OK("Eliminado satisfactoriamente");
    }
    public function reactivate($id)
    {
        ProviderInvoiceRepositorie::reactivateInvoice($id);
        return TransactionResponse::OK("Reactivado satisfactoriamente");
    }
    /* METODOS */
    private function is_valid_url($url)
    {
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }
        $parsed_url = parse_url($url);
        if ($parsed_url['host'] !== 'siat.impuestos.gob.bo' || $parsed_url['path'] !== '/consulta/QR') {
            return false;
        }
        if (!isset($parsed_url['query'])) {
            return false;
        }
        parse_str($parsed_url['query'], $query_params);
        $required_params = ['nit', 'cuf', 'numero', 't'];
        foreach ($required_params as $param) {
            if (!isset($query_params[$param])) {
                return false;
            }
        }
        if (empty($query_params['nit']) || empty($query_params['cuf']) || empty($query_params['numero']) || empty($query_params['t'])) {
            return false;
        }
        return true;
    }

    private function ensureUrlHasTEquals2($url)
    {
        $parsedUrl = parse_url($url);

        // Extraer los parámetros existentes
        parse_str($parsedUrl['query'] ?? '', $queryParams);

        // Verificar si ya está 't=2'
        if (!isset($queryParams['t'])) {
            $queryParams['t'] = 2;
        }

        // Reconstruir la query string
        $newQuery = http_build_query($queryParams);

        // Reconstruir la URL final
        $finalUrl = $parsedUrl['scheme'] . '://' . $parsedUrl['host'] . $parsedUrl['path'] . '?' . $newQuery;

        return $finalUrl;
    }

    /* END METODOS */
}