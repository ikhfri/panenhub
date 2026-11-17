<?php

namespace Database\Seeders;

use App\Models\BuyerProfile;
use App\Models\FarmerProfile;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        // Farmer 1
        $farmer1 = User::updateOrCreate(
            ['email' => 'budi@panenhub.test'],
            [
                'name' => 'Budi Santoso',
                'password' => 'FarmerPanenHub123!',
                'role' => 'farmer',
                'phone' => '081234567801',
                'is_active' => true,
            ]
        );

        FarmerProfile::updateOrCreate(
            ['user_id' => $farmer1->id],
            [
                'farm_name' => 'Kebun Pak Budi',
                'description' => 'Petani sayuran segar dari Bogor.',
                'whatsapp_number' => '081234567801',
                'province' => 'Jawa Barat',
                'city' => 'Bogor',
                'address' => 'Bogor, Jawa Barat',
                'verification_status' => 'verified',
                'verified_at' => now(),
            ]
        );

        // Farmer 2
        $farmer2 = User::updateOrCreate(
            ['email' => 'ahmad@panenhub.test'],
            [
                'name' => 'Ahmad Fauzi',
                'password' => 'FarmerPanenHub123!',
                'role' => 'farmer',
                'phone' => '081234567802',
                'is_active' => true,
            ]
        );

        FarmerProfile::updateOrCreate(
            ['user_id' => $farmer2->id],
            [
                'farm_name' => 'Tani Makmur',
                'description' => 'Menyediakan hasil pertanian lokal berkualitas.',
                'whatsapp_number' => '081234567802',
                'province' => 'Jawa Barat',
                'city' => 'Cianjur',
                'address' => 'Cianjur, Jawa Barat',
                'verification_status' => 'verified',
                'verified_at' => now(),
            ]
        );

        // Buyer
        $buyer = User::updateOrCreate(
            ['email' => 'buyer@panenhub.test'],
            [
                'name' => 'Rina Amelia',
                'password' => 'BuyerPanenHub123!',
                'role' => 'buyer',
                'phone' => '081234567803',
                'is_active' => true,
            ]
        );

        BuyerProfile::updateOrCreate(
            ['user_id' => $buyer->id],
            [
                'company_name' => null,
                'description' => 'Pembeli produk pertanian lokal.',
            ]
        );
    }
}
