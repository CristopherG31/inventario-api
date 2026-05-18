<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Categoria;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Categoria::create([
            'nombre' => 'Electrónicos',
            'descripcion' => 'Productos electrónicos',
            'estado' => true
        ]);

        Categoria::create([
            'nombre' => 'Ropa',
            'descripcion' => 'Prendas de vestir',
            'estado' => true
        ]);

        Categoria::create([
            'nombre' => 'Accesorios',
            'descripcion' => 'Accesorios diversos',
            'estado' => true
        ]);

        Categoria::create([
            'nombre' => 'Bebidas',
            'descripcion' => 'Bebidas y refrescos',
            'estado' => true
        ]);

        Categoria::create([
            'nombre' => 'Hogar',
            'descripcion' => 'Productos para el hogar',
            'estado' => true
        ]);//
    }
}
