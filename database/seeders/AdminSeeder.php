<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
                User::create([
            'name' => 'Administrador',
            'email' => 'adriangonzalez1.uber@gmail.com',
            'telefono' => '3324601715',
            'rol' => 'admin',
            'estado' => true,
            'password' => Hash::make('P0480498122'),
                ]);

                User::create([
            'name' => 'Profesor',
            'email' => 'profesor@gmail.com',
            'telefono' => '3312345678',
            'rol' => 'admin',
            'estado' => true,
            'password' => Hash::make('0987654321')

                ]);
    }
}
