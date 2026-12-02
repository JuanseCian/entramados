<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // En una instalación nueva (migrate:fresh) la tabla todavía está vacía en
        // este punto: OrganismosSeeder ya incluye estas 5 instituciones con sus
        // IDs fijos (10-14), así que insertarlas aquí chocaría contra el
        // auto_increment (quedarían con IDs 1-5) y luego con el propio seeder.
        // Esta migración solo debe parchear bases de datos ya sembradas.
        if (DB::table('organismos')->count() === 0) {
            return;
        }

        $nuevos = [
            'CENTRO DE REFERENCIA',
            'PATRONATO DE LIBERADOS',
            'UNIDAD PENITENCIARIA',
            'ESCUELA',
            'CENTRO SOCIOEDUCATIVO',
        ];

        foreach ($nuevos as $descripcion) {
            $existe = DB::table('organismos')->where('descripcion', $descripcion)->exists();

            if (! $existe) {
                DB::table('organismos')->insert([
                    'descripcion' => $descripcion,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('organismos')->whereIn('descripcion', [
            'CENTRO DE REFERENCIA',
            'PATRONATO DE LIBERADOS',
            'UNIDAD PENITENCIARIA',
            'ESCUELA',
            'CENTRO SOCIOEDUCATIVO',
        ])->delete();
    }
};
