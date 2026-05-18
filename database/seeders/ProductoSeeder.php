<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
Producto::create([
    'codigo' => 'P001',
    'nombre' => 'Laptop HP',
    'descripcion' => 'Laptop para trabajo y estudio',
    'categoria_id' => 1,
    'precio_compra' => 8000,
    'precio_venta' => 12000,
    'stock' => 10,
    'stock_minimo' => 2,
    'imagen' => null,
    'estado' => true
]);

Producto::create([
    'codigo' => 'P002',
    'nombre' => 'Camiseta básica',
    'descripcion' => 'Camiseta de algodón',
    'categoria_id' => 2,
    'precio_compra' => 80,
    'precio_venta' => 150,
    'stock' => 50,
    'stock_minimo' => 10,
    'imagen' => null,
    'estado' => true
]);

Producto::create([
    'codigo' => 'P003',
    'nombre' => 'Audífonos Bluetooth',
    'descripcion' => 'Audífonos inalámbricos',
    'categoria_id' => 1,
    'precio_compra' => 300,
    'precio_venta' => 600,
    'stock' => 25,
    'stock_minimo' => 5,
    'imagen' => null,
    'estado' => true
]);

Producto::create([
    'codigo' => 'P004',
    'nombre' => 'Botella de agua',
    'descripcion' => 'Botella reutilizable',
    'categoria_id' => 4,
    'precio_compra' => 40,
    'precio_venta' => 80,
    'stock' => 100,
    'stock_minimo' => 20,
    'imagen' => null,
    'estado' => true
]);

Producto::create([
    'codigo' => 'P005',
    'nombre' => 'Silla de oficina',
    'descripcion' => 'Silla ergonómica para escritorio',
    'categoria_id' => 5,
    'precio_compra' => 1500,
    'precio_venta' => 2500,
    'stock' => 5,
    'stock_minimo' => 1,
    'imagen' => null,
    'estado' => true
]);
    }
}
