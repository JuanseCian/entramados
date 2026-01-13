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
        Schema::create('legajos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_del_menor', 255);
            $table->string('dni', 20);
            $table->date('fecha_ingreso');
            $table->text('motivo_ingreso');
            $table->unsignedBigInteger('referente_familiar_id')->nullable();
            $table->string('encargado_caso', 255);
            $table->string('fecha_nacimiento', 30);
            $table->string('dirreccion', 70);
            $table->integer('codigo_postal');
            $table->boolean('cud'); // Campo 'cud'
            $table->unsignedBigInteger('id_problematicas');
            $table->unsignedBigInteger('id_sub');
            $table->timestamps();

            // Definir la clave foránea
            $table->foreign('referente_familiar_id')->references('id')->on('referente_familiar')->onDelete('set null');
            $table->foreign('id_problematicas')->references('id')->on('problematicas')->onDelete('cascade');
            $table->foreign('id_sub')->references('id')->on('sub_problematicas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legajos');
    }
};
