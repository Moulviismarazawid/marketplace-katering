<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // MERCHANT DEMO
            $merchantUser = User::updateOrCreate(
                ['email' => 'merchant@demo.test'],
                [
                    'name' => 'Merchant Demo',
                    'password' => Hash::make('password'),
                    'role' => 'merchant',
                    'remember_token' => Str::random(10),
                ]
            );

            $merchant = \App\Models\Merchant::updateOrCreate(
                ['user_id' => $merchantUser->id],
                [
                    'company_name' => 'Katering Nusantara',
                    'address' => 'Jl. Contoh No. 1',
                    'city' => 'Bandar Lampung',
                    'phone' => '08123456789',
                    'description' => 'Katering harian untuk kantor.',
                    'is_active' => true,
                ]
            );

            \App\Models\MenuItem::updateOrCreate(
                ['merchant_id' => $merchant->id, 'name' => 'Paket Ayam Geprek'],
                [
                    'description' => 'Nasi + ayam geprek + sambal + lalap',
                    'price' => 18000,
                    'category' => 'nasi',
                    'is_active' => true,
                ]
            );

            \App\Models\MenuItem::updateOrCreate(
                ['merchant_id' => $merchant->id, 'name' => 'Paket Rendang'],
                [
                    'description' => 'Nasi + rendang + sayur',
                    'price' => 25000,
                    'category' => 'nasi',
                    'is_active' => true,
                ]
            );

            \App\Models\MenuItem::updateOrCreate(
                ['merchant_id' => $merchant->id, 'name' => 'Paket Vegetarian'],
                [
                    'description' => 'Nasi merah + tumis sayur + tahu/tempe',
                    'price' => 20000,
                    'category' => 'vegetarian',
                    'is_active' => true,
                ]
            );

            // CUSTOMER DEMO
            $customerUser = User::updateOrCreate(
                ['email' => 'customer@demo.test'],
                [
                    'name' => 'Customer Demo',
                    'password' => Hash::make('password'),
                    'role' => 'customer',
                    'remember_token' => Str::random(10),
                ]
            );

            \App\Models\Customer::updateOrCreate(
                ['user_id' => $customerUser->id],
                [
                    'office_name' => 'PT Kantor Sejahtera',
                    'address' => 'Jl. Kantor No. 2',
                    'city' => 'Bandar Lampung',
                    'phone' => '0899999999',
                    'pic_name' => 'Budi',
                ]
            );
        });
    }
}