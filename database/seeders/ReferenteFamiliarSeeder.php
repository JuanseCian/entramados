<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReferenteFamiliarSeeder extends Seeder
{
    public function run()
    {
        DB::table('referente_familiar')->insert([
            [
                'nombre' => 'Juan',
                'apellido' => 'Pérez',
                'telefono' => '1234567890',
                'dni' => '12345678',
                'direccion' => 'Calle Falsa 123',
                'id_provincia' => 1, // Asegúrate de que estos IDs existan en tu base de datos
                'id_localidad' => 1,
                'representante' => 'Pedro Pérez',
            ],
            // Puedes agregar más registros aquí si es necesario
        ]);
    }
}
