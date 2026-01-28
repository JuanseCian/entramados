<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EncargadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('encargado')->insert([
            ['nombre' => 'José Pablo', 'apellido' => 'Correa', 'dni' => '26512720', 'telefono' => '3364-635012', 'direccion' => 'Italia 259', 'id_localidad' => 5],
            ['nombre' => 'Victoria', 'apellido' => 'Gianelli', 'dni' => '4358933', 'telefono' => '3364-362453', 'direccion' => 'Rivadavia 463', 'id_localidad' => 5],
            ['nombre' => 'Soledad', 'apellido' => 'Belaza', 'dni' => '31850408', 'telefono' => '3364-526704', 'direccion' => 'Mansilla 1028', 'id_localidad' => 5],
            ['nombre' => 'Natalia Luján', 'apellido' => 'Sarli', 'dni' => '26388940', 'telefono' => '3364-624290', 'direccion' => 'Echeverria 15', 'id_localidad' => 5],
        ]);
    }
}
