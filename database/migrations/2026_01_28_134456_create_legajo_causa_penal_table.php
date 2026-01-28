<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legajo_causa_penal', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('legajo_id');
            $table->unsignedBigInteger('causa_penal_id');

            $table->unsignedBigInteger('IPP');

            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->date('fecha')->nullable();
            $table->text('descripcion')->nullable();

            // Unique compuesto
            $table->unique(['legajo_id', 'causa_penal_id'], 'unique_legajo_causa');

            // FKs
            $table->foreign('legajo_id')
                  ->references('id')->on('legajo')
                  ->onDelete('cascade');

            $table->foreign('causa_penal_id')
                  ->references('id')->on('causa_penal')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legajo_causa_penal');
    }
};
