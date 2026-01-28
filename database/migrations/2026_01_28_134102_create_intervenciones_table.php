<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('intervenciones', function (Blueprint $table) {
            $table->id();

            $table->date('fecha')->nullable();

            $table->unsignedBigInteger('tipo_intervencion_id')->nullable();
            $table->unsignedBigInteger('legajo_id');
            $table->unsignedBigInteger('derivacion_id')->nullable();
            $table->unsignedBigInteger('problematica_id')->nullable();
            $table->unsignedBigInteger('sub_problematica_id')->nullable();

            $table->string('descripcion', 500)->nullable();

            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable();

            // FKs
            $table->foreign('legajo_id')
                  ->references('id')->on('legajo')
                  ->onDelete('cascade');

            $table->foreign('derivacion_id')
                  ->references('id')->on('derivacion')
                  ->onDelete('set null')
                  ->onUpdate('cascade');

            $table->foreign('problematica_id')
                  ->references('id')->on('problematica')
                  ->onDelete('restrict')
                  ->onUpdate('cascade');

            $table->foreign('sub_problematica_id')
                  ->references('id')->on('sub_problematica')
                  ->onDelete('set null')
                  ->onUpdate('cascade');

            $table->foreign('tipo_intervencion_id')
                  ->references('id')->on('tipo_intervencion')
                  ->onDelete('set null')
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('intervenciones');
    }
};
