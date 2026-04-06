<?php

namespace App\Repositories;

use App\Models\Homologation;
use App\Helpers\HandlerTable;
use App\Helpers\Responses\TransactionResponse;

class HomologationRepository
{
    public static function getHomologationProducts()
    {
        return Homologation::where('status', 1)->get();
    }
    public static function getHomologationProductById($id)
    {
        return Homologation::find($id);
    }
    public static function storeHomologationProduct($HomologationProduct)
    {
        $homologation = new Homologation();
        $homologation->sap_sku = $HomologationProduct["sap_sku"];
        $homologation->provider_nit = $HomologationProduct["provider_nit"];
        $homologation->provider_name = $HomologationProduct["provider_name"];
        $homologation->provider_sku = $HomologationProduct["provider_sku"];
        $homologation->provider_description = $HomologationProduct["provider_description"] != null ? $HomologationProduct["provider_description"] : "S/N";

        $homologation->status = "1";
        $homologation->save();

        return TransactionResponse::OK("Guardado satisfactoriamente", $homologation);
    }
    public static function updateHomologationProduct($HomologationProduct)
    {
        if (Homologation::where('provider_sku', '=', $HomologationProduct["provider_sku"])
            ->where('id', '!=', $HomologationProduct["id"])->exists()
        ) {
            return TransactionResponse::WARNING("Este SKU de Proveedor ya existe en la base de datos");
        }

        $homologation = Homologation::find($HomologationProduct["id"]);
        if ($homologation === null) {
            return TransactionResponse::ERROR("Homologation not found");
        }

        $homologation->sap_sku = $HomologationProduct["sap_sku"];
        $homologation->provider_nit = $HomologationProduct["provider_nit"];
        $homologation->provider_name = $HomologationProduct["provider_name"];
        $homologation->provider_sku = $HomologationProduct["provider_sku"];
        $homologation->provider_description = $HomologationProduct["provider_description"] != null ? $HomologationProduct["provider_description"] : "S/N";

        $homologation->update();

        return TransactionResponse::OK("Actualizado satisfactoriamente", $homologation);
    }
    public static function deleteHomologationProduct($id)
    {
        $homologation = Homologation::find($id);
        if ($homologation === null) {
            return TransactionResponse::ERROR("Homologation not found");
        }

        $homologation->delete(); // Elimina físicamente el registro

        return TransactionResponse::OK("Eliminado satisfactoriamente");
    }
    public static function getHomologatedProducts()
    {
        return Homologation::all()->toArray();
    }
}