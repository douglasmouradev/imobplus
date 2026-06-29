<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->updateOrCreate(
            ['email' => 'admin@imobplus.local'],
            [
                'name' => 'Administrador Imob+',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );

        $user->forceFill(['is_super_admin' => true])->save();

        $user->assignRole('super_admin');
    }
}
