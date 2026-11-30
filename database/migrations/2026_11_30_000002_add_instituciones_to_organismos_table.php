<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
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
