<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legajo', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('organismo_id')->nullable();
            $table->string('fase', 100)->nullable();
            $table->string('nombre', 700);
            $table->string('apellido', 30)->nullable();
            $table->string('dni', 15)->unique();
            $table->unsignedBigInteger('id_genero')->nullable();

            $table->date('fecha_ingreso');
            $table->text('motivo_ingreso');

            $table->unsignedBigInteger('id_referente_familiar')->nullable();
            $table->unsignedBigInteger('id_encargado');
            $table->unsignedBigInteger('id_localidad');

            $table->date('fecha_nacimiento');
            $table->string('telefono', 30)->nullable();
            $table->string('direccion', 70);

            $table->unsignedBigInteger('id_barrio')->nullable();
            $table->unsignedBigInteger('id_cud')->nullable();

            $table->unsignedBigInteger('id_problematica');
            $table->unsignedBigInteger('id_sub')->nullable();

            $table->string('numero', 255)->nullable()->unique();

            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            // FKs
            $table->foreign('id_encargado')->references('id')->on('encargado');
            $table->foreign('id_referente_familiar')->references('id')->on('referente_familiar');
            $table->foreign('id_cud')->references('id')->on('cud');
            $table->foreign('id_barrio')->references('id')->on('barrio');
            $table->foreign('id_problematica')->references('id')->on('problematica');
            $table->foreign('id_localidad')->references('id')->on('localidad');
            $table->foreign('id_sub')->references('id')->on('sub_problematica');

            $table->foreign('organismo_id')
                  ->references('id')->on('organismos')
                  ->onDelete('set null')
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legajo');
    }
};
