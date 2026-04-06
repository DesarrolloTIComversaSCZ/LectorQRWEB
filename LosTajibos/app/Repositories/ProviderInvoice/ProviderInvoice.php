<?php

namespace App\Repositories\ProviderInvoice;

use App\Models\ProviderInvoice as mProviderInvoice;

class ProviderInvoice
{
    public static function getProviderInvoicesForIds(array $listIds = [])
    {
        return mProviderInvoice::whereIn('id', $listIds)
                ->with(['details' => function ($query) {
                    $query->orderBy('id');
                }])
                ->get();
    }
    public static function updateProviderInvoice($id, $data)
    {
        $filteredData = array_diff_key($data, array_flip(['created_at', 'updated_at']));
        $filteredData['updated_by'] = Auth()->user()->id;
        return mProviderInvoice::where('id', $id)->update($filteredData);
    }
    public static function destroyInvoice($id)
    {
        $invoice = mProviderInvoice::find($id);
        $invoice->status = 0;
        $invoice->save();
    }
    public static function reactivateInvoice($id)
    {
        $invoice = mProviderInvoice::find($id);
        $invoice->status = 1;
        $invoice->save();
    }
}