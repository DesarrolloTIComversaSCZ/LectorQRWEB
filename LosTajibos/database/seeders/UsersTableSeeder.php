<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Super Admin User',
                'email' => 'superadmin@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'role_id' => 1, // ID del rol SuperAdmin
                'status' => '1',
                'created_by' => null,
                'updated_by' => null,
                'remember_token' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'role_id' => 2,
                'status' => '1',
                'created_by' => null,
                'updated_by' => null,
                'remember_token' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Scanner User',
                'email' => 'scanner@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'role_id' => 3,
                'status' => '1',
                'created_by' => null,
                'updated_by' => null,
                'remember_token' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
