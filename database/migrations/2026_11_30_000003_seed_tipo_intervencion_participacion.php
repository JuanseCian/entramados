<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // IDs fijos (144, 145) para no chocar con los IDs 1-143 que
        // TipoIntervencionSeeder inserta explícitamente al sembrar desde cero.
        $registros = [
            144 => 'Actividad grupal',
            145 => 'Acompañamiento individual',
        ];

        foreach ($registros as $id => $nombre) {
            $existe = DB::table('tipo_intervencion')
                ->whereRaw('LOWER(nombre) = ?', [mb_strtolower($nombre)])
                ->exists();

            if (!$existe) {
                DB::table('tipo_intervencion')->insert([
                    'id' => $id,
                    'nombre' => $nombre,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('tipo_intervencion')
            ->whereRaw('LOWER(nombre) IN (?, ?)', ['actividad grupal', 'acompañamiento individual'])
            ->delete();
    }
};
