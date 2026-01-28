<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ZonaBarrioSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('zona_barrio')->insert([
            ['id'=>1,'nombre'=>'NORTE'],
            ['id'=>2,'nombre'=>'SUR'],
            ['id'=>3,'nombre'=>'OESTE'],
            ['id'=>4,'nombre'=>'CENTRO'],
            ['id'=>5,'nombre'=>'DELEGACIONES'],
        ]);
    }
}
