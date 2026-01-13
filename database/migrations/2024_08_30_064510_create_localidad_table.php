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
        
        Schema::create('localidad', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->integer('codigo_postal');
            $table->foreignId('id_provincia')->constrained('provincia');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('localidad');
    }
};
