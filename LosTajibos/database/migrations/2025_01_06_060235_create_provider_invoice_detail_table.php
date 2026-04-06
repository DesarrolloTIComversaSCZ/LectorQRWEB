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
        Schema::create('provider_invoice_detail', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->integer('quantity');
            $table->string('um');
            $table->string('description');
            $table->decimal('unit_price', 10, 2);
            $table->decimal('discount', 10, 2);
            $table->decimal('sub_total', 10, 2);
            $table->unsignedBigInteger('provider_invoice_id');
            $table->foreign('provider_invoice_id')->references('id')->on('provider_invoices')->onDelete('cascade');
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
        Schema::dropIfExists('provider_invoice_detail');
    }
};