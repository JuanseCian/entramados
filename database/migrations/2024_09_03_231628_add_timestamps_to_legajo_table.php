<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTimestampsToLegajoTable extends Migration
{
    public function up()
    {
        Schema::table('legajo', function (Blueprint $table) {
            $table->timestamps(); // Agrega las columnas created_at y updated_at
        });
    }

    public function down()
    {
        Schema::table('legajo', function (Blueprint $table) {
            $table->dropTimestamps(); // Elimina las columnas si se revierte la migración
        });
    }
}

