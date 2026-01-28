<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barrio', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 30);
            
            $table->unsignedBigInteger('id_localidad');
            $table->unsignedBigInteger('zona_barrio_id')->nullable();
            
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_localidad')->references('id')->on('localidad')->onDelete('cascade');
            $table->foreign('zona_barrio_id')->references('id')->on('zona_barrio')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barrio');
    }
};