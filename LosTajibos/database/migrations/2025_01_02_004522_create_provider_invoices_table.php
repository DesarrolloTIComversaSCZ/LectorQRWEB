<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('provider_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('cuf');
            $table->bigInteger('invoice_number');
            $table->string('provider_nit');
            $table->string('commercial_name');
            $table->dateTime('date');
            $table->double('amount', 15, 2);
            $table->string('type')->comment("1:GoodsReceipt, 2:VendorInvoice, 3:Journal Entry");
            $table->text('observation');
            $table->string('status_invoice');
            $table->text('sap_response');
            $table->string('sap_sync_status');
            $table->string("status")->default("1")->comment("0:inactive, 1:active");
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('provider_invoices');
    }
};