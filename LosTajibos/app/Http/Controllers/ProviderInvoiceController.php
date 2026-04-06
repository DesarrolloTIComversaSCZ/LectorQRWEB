<?php

namespace App\Http\Controllers;

use App\Helpers\Responses\TransactionResponse;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\ProviderInvoice as ModelProviderInvoice;
use App\Models\ProviderInvoiceDetail;
use App\Services\Invoices\ProviderInvoice;
use App\Helpers\Enums\HTTP\Status;
use App\Helpers\Enums\Enum;
use App\Helpers\Responses\HTTPResponse;
use App\Services\SAP\Drafts\GoodsReceipt;
use App\Services\SAP\Drafts\VendorInvoice;

class ProviderInvoiceController extends Controller
{
    public function index()
    {
        session(['view' => 'provider.invoice.index']);
        $ProviderInvoice = new ProviderInvoice();
        return view('ProviderInvoices.index', ["invoices" => $ProviderInvoice->getInvoices()]);
    }
    public function synchronized()
    {
        session(['view' => 'provider.invoice.synchronized']);
        $ProviderInvoice = new ProviderInvoice();
        return view('ProviderInvoices.synchronizedInvoices', ["invoices" => $ProviderInvoice->getInvoicesSynchronized()]);
    }
    public function failed()
    {
        session(['view' => 'provider.invoice.failed']);
        $ProviderInvoice = new ProviderInvoice();
        return view('ProviderInvoices.failedsInvoices', ["invoices" => $ProviderInvoice->getInvoicesFailed()]);
    }
    public function create()
    {
        session(['view' => 'provider.invoice.create']);
        return view('ProviderInvoices.create');
    }
    public function show($id)
    {
        $response = (new ProviderInvoice())->getInvoiceById($id);
        if ($response->status == Enum::TRANSACTION_RESPONSE['OK']) {
            return view('ProviderInvoices.show', ['invoice' => $response->data]);
        } else {
            abort(404);
        }
    }
    public function obtener($id)
    {
        session(['view' => 'provider.invoice.create']);
        try {
            return (new ProviderInvoice())->getInvoiceById($id);
        } catch (Exception $e) {
            return TransactionResponse::ERROR($e->getMessage(), $e);
        }
    }
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $request->validate([
                'invoice_number' => 'required',
                'date' => 'required|date',
                'cuf' => 'required|string',
                'nit' => 'required|string|max:20',
                'company_name' => 'required|string|max:255',
                'total' => 'required',
                'type' => 'required|in:1,2,3',
                'status' => 'required|string|max:20',
            
               // Solo requerido si type es 1
                'detail' => 'required_if:type,1|array',
                'detail.*.code' => 'required_if:type,1|string|max:50',
                'detail.*.quantity' => 'required_if:type,1|numeric|min:1',
                'detail.*.um' => 'required_if:type,1|string|max:50',
                'detail.*.description' => 'required_if:type,1|string|max:255',
                'detail.*.unit_price' => 'required_if:type,1|numeric',
                'detail.*.discount' => 'required_if:type,1|numeric',
                'detail.*.sub_total' => 'required_if:type,1|numeric',

            ]);
            if (DB::table('provider_invoices')->where('cuf', '=', $request->cuf)->exists()) {
                return TransactionResponse::WARNING("Esta factura ya existe en la base de datos.");
            }

            $invoice = new ModelProviderInvoice();
            $invoice->cuf = $request->cuf;
            $invoice->invoice_number = $request->invoice_number;
            $invoice->provider_nit = $request->nit;
            $invoice->commercial_name = $request->company_name;
            $invoice->date = Carbon::parse($request->date)->format('Y-m-d H:i:s');
            $invoice->amount = str_replace(',', '', $request->total);
            $invoice->observation = "VALIDA (Pendiente de sincronizar con SAP)";
            $invoice->status_invoice = $request->status;
            $invoice->sap_response = json_encode([]);
            $invoice->sap_sync_status = 0;
            $invoice->type = $request->type;
            $invoice->status = '1';
            $invoice->created_by = auth()->id();
            $invoice->updated_by = auth()->id();
            $invoice->save();

            foreach ($request->detail as $item) {
                $invoiceDetail = new ProviderInvoiceDetail();
                $invoiceDetail->code = preg_replace('/\s+/', ' ', $item['code']);
                $invoiceDetail->quantity = (float)(str_replace(',', '', $item['quantity']));
                $invoiceDetail->um = $item['um'];
                $invoiceDetail->description = $item['description'];
                $invoiceDetail->unit_price = (float) $item['unit_price'];
                $invoiceDetail->discount = (float) $item['discount'];
                $invoiceDetail->sub_total = (float) $item['sub_total'];
                $invoiceDetail->provider_invoice_id = $invoice->id;
                $invoiceDetail->status = '1';
                $invoiceDetail->created_by = auth()->id();
                $invoiceDetail->updated_by = auth()->id();
                $invoiceDetail->save();
            }

            DB::commit();
            return TransactionResponse::OK("Factura y detalles guardados correctamente", $invoice);
        } catch (\Exception $e) {
            DB::rollBack();
            $errorDetails = [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ];
            return TransactionResponse::WARNING("An error occurred while saving the invoice.", $errorDetails);
        }
    }
    public function getInvoiceFromSiat(Request $request)
    {
        try {
            return response()->json((new ProviderInvoice())->getInvoiceFromSiat($request));
        } catch (Exception $e) {
            return TransactionResponse::ERROR("ERROR:".$e->getMessage(), $e);
        }
    }
    public function syncToSAP(Request $request)
    {
        try {
            $this->validate($request, [
                "invoice_ids" => "required|array"
            ]);
            $response = (new ProviderInvoice())->syncToSAP($request->invoice_ids);
            if ($response->status == Enum::TRANSACTION_RESPONSE["OK"]) {
                return HTTPResponse::HTTP201("Creados satisfactoriamente");
            }
            if ($response->status == Enum::TRANSACTION_RESPONSE["WARNING"]) {
                return HTTPResponse::HTTP200($response->message);
            }
            throw new \Exception($response->message);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'trace' => $e->getTrace() // Puedes devolver también el stack trace si es necesario para depuración
            ], 500);
        }
    }
    public function destroy(Request $request)
    {
        $id = $request->invoice_id;
        try {
            $response = (new ProviderInvoice())->destroy($id);
            if ($response->status == Enum::TRANSACTION_RESPONSE["OK"]) {
                return HTTPResponse::HTTP200("Eliminado satisfactoriamente");
            }
            throw new \Exception($response->message);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'trace' => $e->getTrace()
            ], 500);
        }
    }
    public function reactivate(Request $request)
    {
        $id = $request->invoice_id;
        try {
            $response = (new ProviderInvoice())->reactivate($id);
            if ($response->status == Enum::TRANSACTION_RESPONSE["OK"]) {
                return HTTPResponse::HTTP200("Reactivado satisfactoriamente");
            }
            throw new \Exception($response->message);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'trace' => $e->getTrace()
            ], 500);
        }
    }
    public function test()
    {
        // return redirect("/");
        // $request = new Request();
        // return (new ProviderInvoice())->getInvoiceFromSiat($request);
        /*try {
            $response = (new ProviderInvoice())->syncToSAP(["179"]);

            return response()->json(json_encode($response));
            if ($response->status == Enum::TRANSACTION_RESPONSE["OK"]) {
                return HTTPResponse::HTTP201("Creados satisfactoriamente");
            }
            if ($response->status == Enum::TRANSACTION_RESPONSE["WARNING"]) {
                return HTTPResponse::HTTP200($response->message);
            }
            throw new \Exception($response->message);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'trace' => $e->getTrace() // Puedes devolver también el stack trace si es necesario para depuración
            ], 500);
        }*/
    }
}
