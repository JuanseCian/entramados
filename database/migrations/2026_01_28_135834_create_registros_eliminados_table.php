<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('registros_eliminados', function (Blueprint $table) {
            $table->id();
            $table->string('tabla', 255);
            $table->json('registro');
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamp('deleted_at');
            $table->text('motivo');
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registros_eliminados');
    }
};
