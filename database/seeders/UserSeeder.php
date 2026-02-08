<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'username'   => 'entramados',
            'password'   => Hash::make('entramados2026.'),
            'nivel_id'   => 2, // ← ID del nivel ADMINISTRADOR
            'aprobado'   => 'SI',
            'email'      => 'entramados.sannicolas@gmail.com',
            'nombre'     => 'entramados',
            'apellido'   => 'entramados',
            'created_at' => now(),
        ]);
    }
}
