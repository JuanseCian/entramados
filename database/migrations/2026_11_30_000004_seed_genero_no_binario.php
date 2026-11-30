<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $existe = DB::table('genero')
            ->whereRaw('LOWER(descripcion) LIKE ?', ['%no binario%'])
            ->exists();

        if (!$existe) {
            DB::table('genero')->insert([
                'descripcion' => 'NO BINARIO',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('genero')
            ->whereRaw('LOWER(descripcion) LIKE ?', ['%no binario%'])
            ->delete();
    }
};
