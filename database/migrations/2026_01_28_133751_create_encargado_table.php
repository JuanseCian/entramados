<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('encargado', function (Blueprint $table) {
            $table->id(); // INT AUTO_INCREMENT

            $table->string('nombre', 20);
            $table->string('apellido', 20);
            $table->string('dni', 15)->unique();
            $table->string('telefono', 30);
            $table->string('direccion', 100);

            $table->unsignedBigInteger('id_localidad');

            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()
                  ->useCurrent()
                  ->useCurrentOnUpdate();

            $table->timestamp('deleted_at')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            // FK
            $table->foreign('id_localidad')
                  ->references('id')
                  ->on('localidad')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('encargado');
    }
};
