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
        Schema::create('homologations', function (Blueprint $table) {
            $table->id();
            $table->string('provider_sku');
            $table->string('provider_description')->default("S/N");
            $table->string('provider_nit');
            $table->string('provider_name')->default("S/N");
            $table->string('sap_sku');
            $table->string('status')->default('1');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('homologations');
    }
};