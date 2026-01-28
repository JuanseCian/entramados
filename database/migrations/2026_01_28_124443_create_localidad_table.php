<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('localidad', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 60)->nullable();
            $table->integer('codigo_postal');
            $table->unsignedBigInteger('id_provincia')->nullable();

            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            // FK
            $table->foreign('id_provincia')
                  ->references('id')
                  ->on('provincia');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('localidad');
    }
};
