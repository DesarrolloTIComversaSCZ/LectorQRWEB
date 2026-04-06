<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HomologationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $data = [
            ['sap_sku' => '10111018', 'provider_sku' => '1217', 'provider_nit' => '1028739027'],
            ['sap_sku' => '10111053', 'provider_sku' => '1155', 'provider_nit' => '1028739027'],
            ['sap_sku' => '10111055', 'provider_sku' => '200201,28', 'provider_nit' => '1028547029'],
            ['sap_sku' => '10111057', 'provider_sku' => '1051', 'provider_nit' => '1028739027'],
            ['sap_sku' => '10111062', 'provider_sku' => '1059', 'provider_nit' => '1028739027'],
            ['sap_sku' => '10112006', 'provider_sku' => '12043', 'provider_nit' => '371588026'],
            ['sap_sku' => '10411041', 'provider_sku' => 'P18', 'provider_nit' => '225780026'],
            ['sap_sku' => '10411115', 'provider_sku' => 'P17', 'provider_nit' => '225780026'],
            ['sap_sku' => '611010', 'provider_sku' => '6748', 'provider_nit' => '373375024'],
            ['sap_sku' => '611013', 'provider_sku' => '5644', 'provider_nit' => '373375024'],
            ['sap_sku' => '611082', 'provider_sku' => '496', 'provider_nit' => '373375024'],
            ['sap_sku' => '611092', 'provider_sku' => '2204', 'provider_nit' => '373375024'],
            ['sap_sku' => '615053', 'provider_sku' => '1536-N', 'provider_nit' => '11335090012'],
        ];

        foreach ($data as $item) {
            DB::table('homologations')->insert([
                'sap_sku' => $item['sap_sku'],
                'provider_sku' => $item['provider_sku'],
                'provider_nit' => $item['provider_nit'],
                'provider_description' => 'S/N', // Descripción por defecto
                'status' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}