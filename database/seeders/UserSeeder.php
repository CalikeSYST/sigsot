<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrNew([
            'email' => 'usuario@sigsot.com',
        ]);

        $user->name = 'Usuario de Prueba';
        $user->password = Hash::make('Usuario123');
        $user->role = 'user';

        $user->save();
    }
}
