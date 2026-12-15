<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'adminmusika'],
            [
                'name' => 'Administrator MUSIKA',
                'email' => 'admin@musika.local',
                'password' => Hash::make('GantiPassword#2026'),
            ]
        );
    }
}
