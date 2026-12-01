<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew([
            'email' => 'admin@sigsot.com',
        ]);

        $admin->name = 'Administrador SIGSOT';
        $admin->password = Hash::make('Admin12345');
        $admin->role = 'admin';

        $admin->save();
    }
}
