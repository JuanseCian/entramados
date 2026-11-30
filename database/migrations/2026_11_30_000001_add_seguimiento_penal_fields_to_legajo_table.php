<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('legajo', function (Blueprint $table) {
            $table->boolean('detenido')->default(false)->after('fase');
            $table->boolean('continua_proceso_penal')->default(false)->after('detenido');
            $table->date('fecha_aprehension')->nullable()->after('continua_proceso_penal');
        });
    }

    public function down(): void
    {
        Schema::table('legajo', function (Blueprint $table) {
            $table->dropColumn(['detenido', 'continua_proceso_penal', 'fecha_aprehension']);
        });
    }
};
