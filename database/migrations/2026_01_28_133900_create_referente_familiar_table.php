<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('referente_familiar', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 20);
            $table->string('apellido', 20);
            $table->string('telefono', 20);
            $table->string('dni', 15)->unique();
            $table->integer('edad')->nullable();
            $table->string('estado_civil', 20)->nullable();
            $table->boolean('representante');
            $table->string('direccion', 20);
            $table->string('relacion', 20)->nullable();
            $table->unsignedBigInteger('id_localidad');
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->unsignedInteger('updated_by')->nullable();
            $table->unsignedInteger('deleted_by')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->foreign('id_localidad')
                  ->references('id')->on('localidad');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referente_familiar');
    }
};

