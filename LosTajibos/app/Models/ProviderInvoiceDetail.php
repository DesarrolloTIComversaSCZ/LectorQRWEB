<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProviderInvoiceDetail extends Model
{
    use HasFactory;
    protected $table = "provider_invoice_detail";
    /**
     * Fillable attributes for mass assignment.
     */
    protected $fillable = [
        'code',
        'quantity',
        'um',
        'description',
        'unit_price',
        'discount',
        'sub_total',
        'provider_invoice_id',
        'status',
        'created_by',
        'updated_by',
    ];


    /**
     * Defines a many-to-one relationship with ProviderInvoice.
     * Each detail belongs to a single provider invoice.
     */
    public function providerInvoice()
    {
        return $this->belongsTo(ProviderInvoice::class, 'provider_invoice_id');
    }

    /**
     * Defines a relationship with the User who created the detail.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Defines a relationship with the User who last updated the detail.
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}