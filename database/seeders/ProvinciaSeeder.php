<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProvinciaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('provincia')->insert([
            ['id' => 1, 'nombre' => 'Buenos Aires', 'created_at' => '2024-10-23 02:25:50'],
            ['id' => 2, 'nombre' => 'Catamarca', 'created_at' => '2024-10-23 02:25:50'],
            ['id' => 3, 'nombre' => 'Chaco', 'created_at' => '2024-10-23 02:25:50'],
            ['id' => 4, 'nombre' => 'Chubut', 'created_at' => '2024-10-23 02:25:50'],
            ['id' => 5, 'nombre' => 'Córdoba', 'created_at' => '2024-10-23 02:25:50'],
            ['id' => 6, 'nombre' => 'Corrientes', 'created_at' => '2024-10-23 02:25:50'],
            ['id' => 7, 'nombre' => 'Entre Ríos', 'created_at' => '2024-10-23 02:25:50'],
            ['id' => 8, 'nombre' => 'Formosa', 'created_at' => '2024-10-23 02:25:50'],
            ['id' => 9, 'nombre' => 'Jujuy', 'created_at' => '2024-10-23 02:25:50'],
            ['id' => 10, 'nombre' => 'La Pampa', 'created_at' => '2024-10-23 02:25:50'],
            ['id' => 11, 'nombre' => 'La Rioja', 'created_at' => '2024-10-23 02:25:50'],
            ['id' => 12, 'nombre' => 'Mendoza', 'created_at' => '2024-10-23 02:25:50'],
            ['id' => 13, 'nombre' => 'Misiones', 'created_at' => '2024-10-23 02:25:50'],
            ['id' => 14, 'nombre' => 'Neuquén', 'created_at' => '2024-10-23 02:25:50'],
            ['id' => 15, 'nombre' => 'Río Negro', 'created_at' => '2024-10-23 02:25:50'],
            ['id' => 16, 'nombre' => 'Salta', 'created_at' => '2024-10-23 02:25:50'],
            ['id' => 17, 'nombre' => 'San Juan', 'created_at' => '2024-10-23 02:25:50'],
            ['id' => 18, 'nombre' => 'San Luis', 'created_at' => '2024-10-23 02:25:50'],
            ['id' => 19, 'nombre' => 'Santa Cruz', 'created_at' => '2024-10-23 02:25:50'],
            ['id' => 20, 'nombre' => 'Santa Fe', 'created_at' => '2024-10-23 02:25:50'],
            ['id' => 21, 'nombre' => 'Santiago del Estero', 'created_at' => '2024-10-23 02:25:50'],
            ['id' => 22, 'nombre' => 'Tierra del Fuego', 'created_at' => '2024-10-23 02:25:50'],
            ['id' => 23, 'nombre' => 'Tucumán', 'created_at' => '2024-10-23 02:25:50'],
        ]);
    }
}
