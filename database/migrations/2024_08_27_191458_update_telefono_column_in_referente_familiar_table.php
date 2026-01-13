<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('referente_familiar', function (Blueprint $table) {
            $table->bigInteger('telefono')->change(); // Cambiar a BIGINT si es necesario
        });
    }

    public function down()
    {
        Schema::table('referente_familiar', function (Blueprint $table) {
            $table->integer('telefono')->change(); // Revertir a INT si es necesario
        });
    }
};
