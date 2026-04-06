<?php

namespace App\Helpers\ChromeDriver;

use App\Helpers\Responses\TransactionResponse;

class ChromeDriver
{
    public $BasePort = 55555;

    public function __construct()
    {
        $this->BasePort = $this->getAvailablePort();
    }
    public function start($basePort = 55555)
    {
        if ($this->BasePort == null) {
            return TransactionResponse::WARNING("No se encontró un puerto disponible. Intente de nuevo en unos segundos.");
        }
        $chromedriverPath = "C:\\SeleniumDriver\\chromedriver.exe";
        $command = "start cmd \"{$chromedriverPath}\" --port=" . $this->BasePort . " > NUL 2>&1";
        exec($command);
        return TransactionResponse::OK("Proceso iniciado exitosamente.");
    }
    public function stop()
    {

        // $killCommand = "taskkill /F /IM chromedriver.exe > NUL 2>&1";
        // exec($killCommand);
        return;

        if ($this->BasePort == null) {
            return TransactionResponse::WARNING("No se encontró el puerto donde debería haber iniciado el proceso.");
        }

        // Run netstat command to check if the port is in use and find the PID
        $command = "netstat -ano | findstr :{$this->BasePort}";
        exec($command, $output, $resultCode);

        // If the port is in use and the PID is found
        if ($resultCode === 0 && isset($output[0])) {
            // Extract PID from the netstat output
            preg_match('/\s*(\d+)$/', $output[0], $matches);
            $pid = $matches[1] ?? null;

            // If PID is found, kill the process
            if ($pid) {
                $killCommand = "taskkill /PID {$pid} /F";
                exec($killCommand, $killOutput, $killResultCode);

                // If taskkill was successful
                if ($killResultCode === 0) {
                    return TransactionResponse::OK("ChromeDriver detenido correctamente.");
                } else {
                    return TransactionResponse::ERROR("No se pudo detener ChromeDriver.");
                }
            } else {
                return TransactionResponse::WARNING("No se encontró el proceso de ChromeDriver asociado al puerto {$this->BasePort}.");
            }
        } else {
            return TransactionResponse::WARNING("No se encontró un proceso de ChromeDriver en el puerto {$this->BasePort}.");
        }
    }
    private function isPortInUse($basePort)
    {
        $command = "netstat -ano | findstr :{$basePort}";
        exec($command, $output, $resultCode);
        if ($resultCode === 0) {
            return true;
        }
        return false;
    }
    private function getAvailablePort()
    {
        //10 ports reserved
        $availablePort = $this->BasePort;
        foreach (range(1, 10) as $i) {
            if (!$this->isPortInUse($availablePort)) {
                return $availablePort;
            }
            $availablePort += 37;
        }
        //If all reserved ports are unavailable, then try with 3 random ports.
        foreach (range(1, 3) as $i) {
            $randomPort = rand(49152, 65535);
            if (!$this->isPortInUse($randomPort)) {
                return $randomPort;
            }
        }
        return null;
    }
}