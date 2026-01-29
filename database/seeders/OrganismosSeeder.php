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
                'descripcion' => 'JUZ. FAM. N° 1',
                'created_at' => '2026-01-24 01:32:30',
                'updated_at' => '2026-01-24 01:52:14',
            ],
            [
                'id' => 2,
                'descripcion' => 'JUZ. FAM. N° 2',
                'created_at' => '2026-01-24 01:32:30',
                'updated_at' => '2026-01-24 01:52:14',
            ],
            [
                'id' => 3,
                'descripcion' => 'JUZ. FAM. N° 3',
                'created_at' => '2026-01-24 01:32:30',
                'updated_at' => '2026-01-24 01:52:14',
            ],
            [
                'id' => 4,
                'descripcion' => 'JUZ. FAM. N° 1',
                'created_at' => '2026-01-24 01:32:30',
                'updated_at' => '2026-01-24 01:52:14',
            ],
            [
                'id' => 5,
                'descripcion' => 'FISCALÍA DE RESP. PENAL JUVENIL',
                'created_at' => '2026-01-24 01:51:04',
                'updated_at' => '2026-01-24 01:51:04',
            ],
            [
                'id' => 6,
                'descripcion' => 'COMISARÍA 1RA',
                'created_at' => '2026-01-24 01:51:35',
                'updated_at' => '2026-01-24 01:51:35',
            ],
            [
                'id' => 7,
                'descripcion' => 'COMISARÍA 2DA',
                'created_at' => '2026-01-24 01:51:35',
                'updated_at' => '2026-01-24 01:51:35',
            ],
            [
                'id' => 8,
                'descripcion' => 'COMISARÍA 3RA',
                'created_at' => '2026-01-24 01:51:35',
                'updated_at' => '2026-01-24 01:51:35',
            ],
            [
                'id' => 9,
                'descripcion' => 'COMISARÍA DE LA MUJER',
                'created_at' => '2026-01-24 01:51:35',
                'updated_at' => '2026-01-24 01:51:35',
            ],
            [
                'id' => 10,
                'descripcion' => 'SERVICIO LOCAL',
                'created_at' => '2026-01-24 01:51:35',
                'updated_at' => '2026-01-24 01:51:35',
            ],
        ]);
    }
}
