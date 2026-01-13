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
        Schema::create('referente_familiar', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 20);
            $table->string('apellido', 20);
            $table->integer('telefono');
            $table->integer('dni');
            $table->integer('edad')->nullable();
            $table->string('estado_civil', 20)->nullable();
            $table->boolean('representante');
            $table->string('direccion', 20);
            $table->string('relacion', 20)->nullable();
            $table->unsignedBigInteger('id_localidad');
            $table->foreign('id_localidad')->references('id')->on('localidades'); // Asegúrate de tener la tabla 'localidades'
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('referente_familiar');
    }
};
