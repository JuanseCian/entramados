<?php



use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCudsTable extends Migration
{
    public function up()
    {
        Schema::create('cud', function (Blueprint $table) {
            $table->id();
            $table->integer('numero_cud');
            $table->string('provincia');
            $table->text('observaciones')->nullable();
            $table->date('vigencia');
            $table->date('vencimiento');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cud');
    }
}
