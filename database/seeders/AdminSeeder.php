<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@panenhub.test'],
            [
                'name' => 'PanenHub Administrator',
                'password' => 'AdminPanenHub123!',
                'role' => 'admin',
                'phone' => '080000000000',
                'is_active' => true,
            ]
        );
    }
}
