<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('derivados', function (Blueprint $table) {
            $table->id();

            $table->string('nombre', 100);
            $table->string('apellido', 100)->nullable();
            $table->string('dni', 15)->nullable();

            $table->unsignedBigInteger('derivacion_id')->nullable();
            $table->unsignedBigInteger('problematica_id')->nullable();

            $table->date('fecha_derivacion');
            $table->boolean('incorporado')->default(false);
            $table->text('motivo_no_incorporacion')->nullable();

            $table->unsignedBigInteger('legajo_id')->nullable();

            $table->timestamps();

            $table->foreign('derivacion_id')
                  ->references('id')->on('derivacion')
                  ->onDelete('set null')
                  ->onUpdate('cascade');

            $table->foreign('problematica_id')
                  ->references('id')->on('problematica')
                  ->onDelete('set null')
                  ->onUpdate('cascade');

            $table->foreign('legajo_id')
                  ->references('id')->on('legajo')
                  ->onDelete('set null')
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('derivados');
    }
};
