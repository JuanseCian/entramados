<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DerivacionSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::parse('2026-01-08 12:10:08');

        DB::table('derivacion')->insert([
            ['descripcion' => 'PRESENTACION ESPONTANEA', 'created_at' => $now],
            ['descripcion' => 'PODER JUDICIAL', 'created_at' => $now],
            ['descripcion' => 'SALUD', 'created_at' => $now],
            ['descripcion' => 'SALUD-CPA', 'created_at' => $now],
            ['descripcion' => 'EDUCACIÓN', 'created_at' => $now],
            ['descripcion' => 'SEGURIDAD', 'created_at' => $now],
            ['descripcion' => 'OPNyA-CENTRO CERRADO RESP. PENAL JUV.', 'created_at' => $now],
            ['descripcion' => 'OPNyA-CENTRO DE REFERENCIA', 'created_at' => $now],
            ['descripcion' => 'OPNyA-DIRECCIONES DEL OPNyA', 'created_at' => $now],
            ['descripcion' => 'OPNyA-LÍNEA 102(CUIDA NIÑOS)', 'created_at' => $now],
            ['descripcion' => 'OPNyA-PROGRAMAS DEL OPNyA', 'created_at' => $now],
            ['descripcion' => 'ORGANISMOS NIÑEZ Y ADOLESCENCIA-CABA', 'created_at' => $now],
            ['descripcion' => 'ORGANISMOS NIÑEZ Y ADOLESCENCIA-NACION(CENNAF)', 'created_at' => $now],
            ['descripcion' => 'ORGANISMOS NIÑEZ Y ADOLESCENCIA-OTRAS PROVINCIAS', 'created_at' => $now],
            ['descripcion' => 'ONG', 'created_at' => $now],
            ['descripcion' => 'ANSES', 'created_at' => $now],
            ['descripcion' => 'PROGRAMA ENVIÓN', 'created_at' => $now],
            ['descripcion' => 'DEFENSORÍA DEL NIÑO-DEFENSA DE ABOGADOS', 'created_at' => $now],
            ['descripcion' => 'PROGRAMA SOCIO-COMUNITARIO', 'created_at' => $now],
            ['descripcion' => 'PROGRAMA MUNICIPAL', 'created_at' => $now],
            ['descripcion' => 'PROGRAMA DE CALLE', 'created_at' => $now],
            ['descripcion' => 'MINISTERIO DESARROLLO SOCIAL DE LA NACIÓN', 'created_at' => $now],
            ['descripcion' => 'MINISTERIO DE TRABAJO PCIA BS. AS.', 'created_at' => $now],
            ['descripcion' => 'REGISTRO NAC. DE PERSONAS MENORES EXTRAVIADAS', 'created_at' => $now],
            ['descripcion' => 'MIN. DE JUSTICIA Y DD HH DE LA NACION', 'created_at' => $now],
            ['descripcion' => 'SECRETARÍA DE DD HH PCIA DE BUENOS AIRES', 'created_at' => $now],
            ['descripcion' => 'MINISTERIO DE LA MUJERES, GÉNEROS Y DIVERSIDAD DE LA NACIÓN', 'created_at' => $now],
            ['descripcion' => 'DEFENSOR DEL PUEBLO DE LA PCIA DE BUENOS AIRES', 'created_at' => $now],
            ['descripcion' => 'MIGRACIONES', 'created_at' => $now],
            ['descripcion' => 'REGISTRO CIVIL', 'created_at' => $now],
            ['descripcion' => 'MUNICIPIO', 'created_at' => $now],
            ['descripcion' => 'SERVICIO PENITENCIARIO', 'created_at' => $now],
            ['descripcion' => 'MINISTERIO DE DESARROLLO SOCIAL PCIA DE BS. AS.', 'created_at' => $now],
            ['descripcion' => 'CAVAJ(CENTRO DE ASISTENCIA A VICTIMAS Y ACCESO A JUSTICIA)', 'created_at' => $now],
            ['descripcion' => 'MINISTERIO DE LAS MUJERES, POLÍTICAS DE GENERO Y DIVERSIDAD SEXUAL PCIA BS. AS.', 'created_at' => $now],
            ['descripcion' => 'OPISU(ORGANISMO PCIAL INTEGRACIO SOCIAL Y URBANA)', 'created_at' => $now],
            ['descripcion' => 'OFICINA DE VIOLENCIA DOMÉSTICA DE LA CORTE SUPREMA DE LA NACIÓN(OVB)', 'created_at' => $now],
        ]);
    }
}
