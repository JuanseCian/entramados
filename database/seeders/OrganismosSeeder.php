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
                'descripcion' => 'FISCALÍA DE RESP. PENAL JUVENIL',
                'created_at' => '2026-01-24 01:51:04',
                'updated_at' => '2026-01-24 01:51:04',
            ],
            [
                'id' => 5,
                'descripcion' => 'COMISARÍA 1RA',
                'created_at' => '2026-01-24 01:51:35',
                'updated_at' => '2026-01-24 01:51:35',
            ],
            [
                'id' => 6,
                'descripcion' => 'COMISARÍA 2DA',
                'created_at' => '2026-01-24 01:51:35',
                'updated_at' => '2026-01-24 01:51:35',
            ],
            [
                'id' => 7,
                'descripcion' => 'COMISARÍA 3RA',
                'created_at' => '2026-01-24 01:51:35',
                'updated_at' => '2026-01-24 01:51:35',
            ],
            [
                'id' => 8,
                'descripcion' => 'COMISARÍA DE LA MUJER',
                'created_at' => '2026-01-24 01:51:35',
                'updated_at' => '2026-01-24 01:51:35',
            ],
            [
                'id' => 9,
                'descripcion' => 'SERVICIO LOCAL',
                'created_at' => '2026-01-24 01:51:35',
                'updated_at' => '2026-01-24 01:51:35',
            ],
            [
                'id' => 10,
                'descripcion' => 'CENTRO DE REFERENCIA',
                'created_at' => '2026-11-30 00:00:00',
                'updated_at' => '2026-11-30 00:00:00',
            ],
            [
                'id' => 11,
                'descripcion' => 'PATRONATO DE LIBERADOS',
                'created_at' => '2026-11-30 00:00:00',
                'updated_at' => '2026-11-30 00:00:00',
            ],
            [
                'id' => 12,
                'descripcion' => 'UNIDAD PENITENCIARIA',
                'created_at' => '2026-11-30 00:00:00',
                'updated_at' => '2026-11-30 00:00:00',
            ],
            [
                'id' => 13,
                'descripcion' => 'ESCUELA',
                'created_at' => '2026-11-30 00:00:00',
                'updated_at' => '2026-11-30 00:00:00',
            ],
            [
                'id' => 14,
                'descripcion' => 'CENTRO SOCIOEDUCATIVO',
                'created_at' => '2026-11-30 00:00:00',
                'updated_at' => '2026-11-30 00:00:00',
            ],
        ]);
    }
}
