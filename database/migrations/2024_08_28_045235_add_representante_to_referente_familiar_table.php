<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('referente_familiar', function (Blueprint $table) {
            $table->string('representante'); // Ajusta el tipo de dato según sea necesario

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('referente_familiar', function (Blueprint $table) {
            $table->dropColumn('representante');

        });
    }
};
