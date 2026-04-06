<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProviderInvoice extends Model
{
    use HasFactory;

    /**
     * Fillable attributes for mass assignment.
     */
    protected $fillable = [
        'cuf',
        'invoice_number',
        'provider_nit',
        'commercial_name',
        'date',
        'amount',
        'observation',
        'status_invoice',
        'sap_response',
        'sap_sync_status',
        'type',
        'status',
        'created_by',
        'updated_by',
    ];

    /**
     * Defines a one-to-many relationship with ProviderInvoiceDetail.
     * A provider invoice can have multiple details.
     */
    public function details()
    {
        return $this->hasMany(ProviderInvoiceDetail::class, 'provider_invoice_id');
    }

    /**
     * Defines a relationship with the User who created the invoice.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Defines a relationship with the User who last updated the invoice.
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}