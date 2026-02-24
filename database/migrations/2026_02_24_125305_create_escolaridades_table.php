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
        Schema::create('escolaridades', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('legajo_id');

            $table->boolean('concurre')->default(false);
            $table->string('institucion')->nullable();
            $table->enum('nivel', ['Primario', 'Secundario', 'Secundario Tecnico'])->nullable();
            $table->string('anio')->nullable();
            $table->string('direccion_institucion')->nullable();

            $table->timestamps();

            $table->foreign('legajo_id')
                ->references('id')
                ->on('legajo')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('escolaridades');
    }
};
