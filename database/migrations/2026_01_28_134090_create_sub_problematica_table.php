<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sub_problematica', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 600);
            $table->unsignedBigInteger('id_problematica')->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->unsignedInteger('updated_by')->nullable();
            $table->unsignedInteger('deleted_by')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            $table->foreign('id_problematica')
                  ->references('id')->on('problematica');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sub_problematica');
    }
};
