<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrganismosSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('organismos')->insert([
            [
                'id' => 1,
                'descripcion' => 'juzgado 11',
                'created_at' => '2026-01-24 01:32:30',
                'updated_at' => '2026-01-24 01:52:14',
            ],
            [
                'id' => 3,
                'descripcion' => 'juzgado 3',
                'created_at' => '2026-01-24 01:33:56',
                'updated_at' => '2026-01-24 01:33:56',
            ],
            [
                'id' => 5,
                'descripcion' => 'g',
                'created_at' => '2026-01-24 01:49:30',
                'updated_at' => '2026-01-24 01:49:30',
            ],
            [
                'id' => 6,
                'descripcion' => 'g',
                'created_at' => '2026-01-24 01:50:37',
                'updated_at' => '2026-01-24 01:50:37',
            ],
            [
                'id' => 7,
                'descripcion' => 't',
                'created_at' => '2026-01-24 01:51:04',
                'updated_at' => '2026-01-24 01:51:04',
            ],
            [
                'id' => 8,
                'descripcion' => 'g',
                'created_at' => '2026-01-24 01:51:35',
                'updated_at' => '2026-01-24 01:51:35',
            ],
        ]);
    }
}
