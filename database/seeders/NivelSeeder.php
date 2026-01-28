<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NivelSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('nivel')->insert([
            ['id'=>1, 'nivel'=>'inactivo'],
            ['id'=>2, 'nivel'=>'administrador'],
            ['id'=>3, 'nivel'=>'usuario'],
            ['id'=>4, 'nivel'=>'programador'],
        ]);
    }
}
