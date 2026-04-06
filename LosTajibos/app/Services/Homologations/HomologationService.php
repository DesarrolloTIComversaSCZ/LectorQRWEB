<?php

namespace App\Services\Homologations;

use App\Repositories\HomologationRepository;
use App\Helpers\HandlerTable;
use App\Helpers\Responses\TransactionResponse;

class HomologationService
{
    public function getHomologations()
    {
        $homologations = HomologationRepository::getHomologationProducts();
        if (count($homologations) == 0) {
            return HandlerTable::GET_HEADERS('homologations');
        }
        $response = [];
        foreach ($homologations as $homologation) {
            $response[] = [
                "id" => $homologation->id,
                "SKU SAP" => $homologation->sap_sku,
                "SKU Proveedor" => $homologation->provider_sku,
                "NIT Proveedor" => $homologation->provider_nit,
                "Nombre Proveedor" => $homologation->provider_name,
                "descripcion" => $homologation->provider_description
            ];
        }
        return $response;
    }
    public function getHomologationById($id)
    {
        $homologation = HomologationRepository::getHomologationProductById($id);
        if ($homologation == null) {
            return HandlerTable::GET_HEADERS('homologations');
        }
        return $homologation->toArray();
    }
    public function storeHomologation($request)
    {

        try {
            $homologation = HomologationRepository::storeHomologationProduct($request);
            return TransactionResponse::OK("Creado satisfactoriamente", $homologation);
        } catch (\Exception $e) {
            return TransactionResponse::ERROR($e->getMessage(), $e);
        }
    }
    public function updateHomologation($request, $id)
    {
        try {
            $homologation = HomologationRepository::updateHomologationProduct($request);
            if ($homologation->status == 1) {
                return TransactionResponse::OK("Actualizado satisfactoriamente", $homologation);
            }
            return $homologation;
        } catch (\Exception $e) {
            return TransactionResponse::ERROR($e->getMessage(), $e);
        }
    }
    public function deleteHomologation($id)
    {
        try {
            return HomologationRepository::deleteHomologationProduct($id);
        } catch (\Exception $e) {
            return TransactionResponse::ERROR($e->getMessage(), $e);
        }
    }
}