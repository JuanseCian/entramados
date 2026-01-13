<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyRepresentanteInReferenteFamiliarTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('referente_familiar', function (Blueprint $table) {
            // Cambia la columna 'representante' para permitir nulos
            $table->string('representante')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('referente_familiar', function (Blueprint $table) {
            // Revertir los cambios en caso de deshacer la migración
            $table->string('representante')->default('valor_predeterminado')->change();
        });
    }
}
