<?php

namespace App\Services\Invoices;

use Symfony\Component\Process\Exception\ProcessFailedException;
use App\Helpers\Responses\TransactionResponse;
use Illuminate\Support\Facades\Storage;
use App\Helpers\Enums\Enum;
use Exception;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\WebDriverBy;
use Facebook\WebDriver\Chrome\ChromeOptions;
use Illuminate\Support\Carbon;

class InvoiceSiat
{
    public $url = "";
    public $cuf = "";
    public $nit = "";
    public $invoice_number = "";
    public $company_name = "";
    public $status = "";
    public $datetime;
    public $total = 0;

    public $file_name = "";

    public $tableData = [];
    public $invoice_type;
    public $BuildConstructor = true;
    public function __construct(string $url, int $invoice_type)
    {
        $this->invoice_type = $invoice_type;
        $url = $this->convertToMiddlePageFormat($url);
        $this->url = $url;
        $this->cuf = $this->getParamFromUrl("cuf");
        $this->nit = $this->getParamFromUrl("nit");
        $this->invoice_number = $this->getParamFromUrl("numero");
        $this->file_name = "factura {$this->nit} {$this->invoice_number} {$this->cuf}.pdf";
        $tabla = $this->getInitialData();
        $this->company_name = $tabla->data->table[0]["NOMBRE_COMERCIAL"];
        $this->status = $tabla->data->table[0]["ESTADO"];
        $this->datetime = (new Carbon($tabla->data->table[0]["FECHA"]))->format('Y-m-d\TH:i');
        $this->total = $tabla->data->table[0]["MONTO"];
    }
    public function getInitialData()
    {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $this->url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HEADER => true
        ]);
        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            curl_close($ch);
            throw new Exception('Error al realizar la solicitud cURL');
        }
        $header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        $body = substr($response, $header_size);

        curl_close($ch);
        libxml_use_internal_errors(true);
        $doc = new \DOMDocument();
        $doc->loadHTML($body);

        $tables = $doc->getElementsByTagName('table');
        if ($tables->length > 2) {
            $table = $tables->item(2);
            $headers = [];
            $rows = [];

            // Procesar las cabeceras
            $thead = $table->getElementsByTagName('thead')->item(0);
            if ($thead) {
                $headerCells = $thead->getElementsByTagName('th');
                foreach ($headerCells as $headerCell) {
                    // Eliminar espacios y puntos de las cabeceras
                    $headerText = trim($headerCell->textContent);
                    $headerText = str_replace('.', '', $headerText); // Eliminar puntos
                    $headerText = preg_replace('/\s+/', '_', $headerText); // Reemplazar espacios por guiones bajos
                    $headers[] = $headerText;
                }
            }

            // Procesar las filas del tbody
            $tbody = $table->getElementsByTagName('tbody')->item(0);
            if ($tbody) {
                $dataRows = $tbody->getElementsByTagName('tr');
                foreach ($dataRows as $row) {
                    $cells = $row->getElementsByTagName('td');
                    $rowData = [];
                    foreach ($cells as $cell) {
                        $rowData[] = trim($cell->textContent);
                    }

                    // Asociar cabeceras con valores
                    if (!empty($rowData)) {
                        $rowAssoc = array_combine($headers, $rowData);
                        $rows[] = $rowAssoc; // Agregar al arreglo de filas asociativas
                    }
                }
            }

            return TransactionResponse::OK("Tabla extraída correctamente", [
                'table' => $rows // JSON de la tabla asociativa
            ]);
        } else {
            return TransactionResponse::WARNING("No se pudieron leer los datos, por favor contacte a soporte");
        }
    }
    public function downloadPDFWithSelenium()
    {

        if ($this->hasInvoiceBeenDownloaded()) {
            return TransactionResponse::OK("La factura ya se encuentra descargada", ["route" => storage_path('app/protected/PDF/Siat/' . $this->file_name)]);
        }
        if (!$this->isChromeDriverRunning()) {
            return TransactionResponse::WARNING("El server esta sobre cargado. Espere unos segundos e intente de nuevo");
        }
        $host = 'http://localhost:55555';

        $options = new ChromeOptions();
        $options->addArguments(['--start-maximized']);
        $options->setExperimentalOption('prefs', [
            "download.default_directory" => "C:\WebProjects\LosTajibos\storage\app\protected\PDF\Siat",
            "download.prompt_for_download" => false,
            "download.directory_upgrade" => true,
        ]);
        $driver = RemoteWebDriver::create($host, DesiredCapabilities::chrome()->setCapability(ChromeOptions::CAPABILITY, $options));
        try {
            $url = $this->url;
            $driver->get($url);
            sleep(3);
            $button = $driver->findElement(
                WebDriverBy::xpath("//button[.//span[text()='Ver Factura']]")
            );
            $button->click();
            sleep(2);
            return TransactionResponse::OK("Descarga satisfactoria", ["route" => storage_path('app/protected/PDF/Siat/' . $this->file_name)]);
        } catch (\Exception $e) {
            return TransactionResponse::ERROR($e->getMessage(), $e);
        } finally {
            $driver->quit();
        }
    }
    public function readPDFWithPython()
    {
        $data_invoice = (object)[];
        $detail = [];
        try {

            if($this->invoice_type == 1){
                $downloadPDFResponse = $this->downloadPDFWithSelenium();
                if ($downloadPDFResponse->status === Enum::TRANSACTION_RESPONSE['OK']) {
                    $storagePathPDF = escapeshellarg($downloadPDFResponse->data->route);
                    $pythonPath = escapeshellarg(base_path() . '/app/Services/Invoices/extract_tableV2.py');
                    $command = 'python ' . $pythonPath . ' ' . $storagePathPDF . '';
                    $output = shell_exec($command);
                    if ($output === null) {
                        throw new Exception("Failed to execute Python script");
                    }
                    $data = json_decode(json_encode(json_decode(str_replace("'", '"', $output), true)), true);
                    // dd($data);
                    if (!$data || empty($data["invoice_details"]) || empty($data['line_items']) || !is_array($data['line_items'])) {
                        throw new Exception("Could not extract 'invoice_details' or 'line_items', or data is invalid");
                    }
                    $data_invoice->cuf = $this->getParamFromUrl("cuf");
                    $data_invoice->invoice_number = $this->getParamFromUrl("numero");
                    $data_invoice->nit = $this->getParamFromUrl("nit");
                    $data_invoice->company_name = $this->company_name;
                    $data_invoice->status = $this->status;
                    $data_invoice->datetime = $this->datetime;
                    foreach ($data['line_items'] as $line) {
                        $line = (object)$line;
                        $item = (object)[];
                        if (!empty($line->codigo)) {
                            $item->code = $line->codigo;
                            $item->quantity = $line->cantidad;
                            $item->um = str_replace("\n", ' ', $line->um);
                            $item->description = str_replace("\n", ' ', $line->descripcion);
                            $item->unit_price = $line->precio_unitario;
                            $item->discount = $line->descuento;
                            $item->sub_total = $line->sub_total;
                            array_push($detail, $item);
                        } else {
                            $this->mapInvoiceData($data_invoice, $line);
                        }
                    }
                    $data_invoice->detail = $detail;
                    $data_invoice->tabla = $this->tableData;
                    return TransactionResponse::OK("Factura obtenida, descargada y leeida satisfactoriamente", (object)$data_invoice);
                }
            }else{
                $data_invoice->cuf = $this->getParamFromUrl("cuf");
                $data_invoice->invoice_number = $this->getParamFromUrl("numero");
                $data_invoice->nit = $this->getParamFromUrl("nit");
                $data_invoice->company_name = $this->company_name;
                $data_invoice->status = $this->status;
                $data_invoice->datetime = $this->datetime;
                $data_invoice->total = $this->total;
                
                return TransactionResponse::OK("Factura obtenida, descargada y leeida satisfactoriamente", (object)$data_invoice);
            }
        } catch (ProcessFailedException $e) {
            return TransactionResponse::ERROR("Python script execution failed: " . $e->getMessage(), $e);
        } catch (Exception $e) {
            return TransactionResponse::ERROR("ERROR: " . $e->getMessage(), $e);
        }
    }
    /* METODOS */
    public function getParamFromUrl($param)
    {
        $parsedUrl = parse_url($this->url);
        if (isset($parsedUrl['query'])) {
            parse_str($parsedUrl['query'], $queryParams);
            return isset($queryParams[$param]) ? $queryParams[$param] : null;
        }
        return "";
    }
    private function mapInvoiceData(&$data_invoice, $line)
    {
        $searchValue = $line->precio_unitario ?? $line->descuento; // Usar descuento si precio_unitario es null

        switch (true) {
            case $searchValue !== null && strpos($searchValue, 'SUBTOTAL Bs') !== false:
                $data_invoice->sub_total = $line->sub_total;
                break;

            case $searchValue !== null && strpos($searchValue, 'DESCUENTO Bs') !== false:
                $data_invoice->discount = $line->sub_total;
                break;

            case $searchValue !== null && strpos($searchValue, 'TOTAL Bs') !== false:
                $data_invoice->total = $line->sub_total;
                break;

            case $searchValue !== null && strpos($searchValue, 'MONTO GIFT CARD') !== false:
                $data_invoice->amount_gift_card = $line->sub_total;
                break;

            case $searchValue !== null && strpos($searchValue, 'IMPORTE BASE') !== false:
                $data_invoice->base_import = $line->sub_total;
                break;

            default:
                break;
        }
    }
    public function isChromeDriverRunning()
    {
        $output = null;
        $resultCode = null;
        exec('tasklist /FI "IMAGENAME eq chromedriver.exe"', $output, $resultCode);
        if ($resultCode === 0 && strpos(implode("\n", $output), "chromedriver.exe") !== false) {
            return true;
        }
        return false;
    }
    public function hasInvoiceBeenDownloaded()
    {
        $filePath = "protected/PDF/Siat/$this->file_name";
        if (Storage::exists($filePath)) {
            return true;
        }
        return false;
    }
    private function convertToMiddlePageFormat(string $url): string
    {
        $parsedUrl = parse_url($url);
        parse_str($parsedUrl['query'] ?? '', $queryParams);

        if (($queryParams['t'] ?? '') === '1') {
            $queryParams['t'] = '2';
        }

        return "{$parsedUrl['scheme']}://{$parsedUrl['host']}{$parsedUrl['path']}?" . http_build_query($queryParams);
    }
}
