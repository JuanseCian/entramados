<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legajo_referente', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('legajo_id');
            $table->unsignedBigInteger('referente_familiar_id');

            $table->timestamps();

            // Unique compuesto
            $table->unique(['legajo_id', 'referente_familiar_id'], 'uq_legajo_referente');

            // Foreign keys
            $table->foreign('legajo_id')
                  ->references('id')->on('legajo')
                  ->onDelete('cascade');

            $table->foreign('referente_familiar_id')
                  ->references('id')->on('referente_familiar')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legajo_referente');
    }
};
