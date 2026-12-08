<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => env('ADMIN_SEED_EMAIL', 'admin@clinica.com.br')],
            [
                'name' => 'Admin Clínica',
                'password' => env('ADMIN_SEED_PASSWORD', 'password'),
            ],
        );
    }
}
