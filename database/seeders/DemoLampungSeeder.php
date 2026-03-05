<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Merchant;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class DemoLampungSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::updateOrCreate(
            ['email' => 'superadmin@demo.test'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('password'),
                'role' => 'super_admin',
            ]
        );

        $user1 = User::updateOrCreate(
            ['email' => 'tapis@demo.test'],
            [
                'name' => 'Resto Tapis Rasa',
                'password' => bcrypt('password'),
                'role' => 'merchant',
            ]
        );

        $merchant1 = Merchant::updateOrCreate(
            ['user_id' => $user1->id],
            [
                'company_name' => 'Resto Tapis Rasa',
                'address' => 'Jl. Pagar Alam No. 45, Bandar Lampung',
                'city' => 'Bandar Lampung',
                'phone' => '0721-123456',
                'description' => 'Restoran和家庭料理 dengan menu Nusantara Authentic',
                'is_active' => true,
                'approved_at' => now(),
                'approved_by' => $superAdmin->id,
            ]
        );

        MenuItem::updateOrCreate(
            ['merchant_id' => $merchant1->id, 'name' => 'Nasi Rendang Special'],
            [
                'description' => 'Rendang daging sapi khas Minang dengan rempah pilihan',
                'photo_path' => null,
                'price' => 35000,
                'category' => 'nasi',
                'is_active' => true,
            ]
        );

        MenuItem::updateOrCreate(
            ['merchant_id' => $merchant1->id, 'name' => 'Nasi Diet Box'],
            [
                'description' => 'Menu diet sehat dengan ayam panggang dan sayuran',
                'photo_path' => null,
                'price' => 28000,
                'category' => 'diet',
                'is_active' => true,
            ]
        );

        $user2 = User::updateOrCreate(
            ['email' => 'krakatau@demo.test'],
            [
                'name' => 'Dapur Krakatau',
                'password' => bcrypt('password'),
                'role' => 'merchant',
            ]
        );

        $merchant2 = Merchant::updateOrCreate(
            ['user_id' => $user2->id],
            [
                'company_name' => 'Dapur Krakatau',
                'address' => 'Jl. Zainal Abidin Pagaralam, Bandar Lampung',
                'city' => 'Bandar Lampung',
                'phone' => '0721-789012',
                'description' => 'Katering家庭 with modern twist',
                'is_active' => true,
                'approved_at' => now(),
                'approved_by' => $superAdmin->id,
            ]
        );

        MenuItem::updateOrCreate(
            ['merchant_id' => $merchant2->id, 'name' => 'Mie Goreng Seafood'],
            [
                'description' => 'Mie goreng dengan topping seafood segar',
                'photo_path' => null,
                'price' => 30000,
                'category' => 'mie',
                'is_active' => true,
            ]
        );

        MenuItem::updateOrCreate(
            ['merchant_id' => $merchant2->id, 'name' => 'Vegetarian Bowl'],
            [
                'description' => 'Menu vegetarian dengan sayuran organik',
                'photo_path' => null,
                'price' => 25000,
                'category' => 'vegetarian',
                'is_active' => true,
            ]
        );
    }
}
