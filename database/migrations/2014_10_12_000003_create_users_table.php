<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // int auto_increment primary

            $table->string('username', 20);
            $table->string('password', 80);
            $table->unsignedBigInteger('nivel_id');

            $table->string('aprobado', 2)->nullable();
            $table->string('email', 50)->unique();

            $table->string('nombre', 30)->nullable();
            $table->string('apellido', 30)->nullable();

            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();

            // FK
            $table->foreign('nivel_id')->references('id')->on('nivel');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
