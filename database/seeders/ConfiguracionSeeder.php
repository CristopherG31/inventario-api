<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Configuracion;

class ConfiguracionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Configuracion::create([
            'nombre_tienda' => 'Tienda Control',
            'correo_contacto' => 'contacto@tienda.com',
            'telefono' => '3312345678',
            'direccion' => 'Guadalajara, Jalisco',
            'moneda' => 'MXN',
            'estado' => true
            
        ]);
    }
}
