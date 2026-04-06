<?php

namespace App\Infraestructure\SAP;

use App\Helpers\Responses\TransactionResponse;
use Exception;

class BusinessPartner extends BaseSAP
{
    public function __construct($token = "")
    {
        parent::__construct($token);
    }
    public function getCardCodeByFederalTaxID($federalTaxID)
    {
        try {
            $sap_response = $this->get("BusinessPartners", [
                '$filter' => "FederalTaxID eq '$federalTaxID' and CardType eq 'S'",
                '$select' => "CardCode"
            ]);
    
            if ($sap_response != null && count($sap_response) > 0 && count($sap_response["value"]) > 0) {
                return TransactionResponse::OK("Datos obtenidos satisfactoriamente", $sap_response["value"][0]);
            }
            return TransactionResponse::WARNING("No existe un Cliente con este NIT [$federalTaxID] en SAP");
        } catch (\Exception $e) {
            return TransactionResponse::ERROR("Error al obtener el cliente de SAP", $e);
        }
    }
}