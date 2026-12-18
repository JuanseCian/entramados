<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Legajo de Prodenya vinculado (lo informa Prodenya por la API al vincularlos).
     */
    public function up(): void
    {
        Schema::table('legajo', function (Blueprint $table) {
            $table->string('prodenya_legajo_numero', 50)->nullable();
            $table->string('prodenya_url', 255)->nullable();
            $table->timestamp('prodenya_vinculado_en')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('legajo', function (Blueprint $table) {
            $table->dropColumn(['prodenya_legajo_numero', 'prodenya_url', 'prodenya_vinculado_en']);
        });
    }
};
