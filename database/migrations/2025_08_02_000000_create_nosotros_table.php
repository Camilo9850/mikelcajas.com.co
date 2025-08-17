<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNosotrosTable extends Migration
{
    public function up()
    {
        Schema::create('nosotros', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descripcion');
            $table->string('icono')->nullable();
            $table->string('imagen')->nullable();
            $table->string('tipo')->nullable(); // vision, mision, valores, historia, etc.
            $table->integer('orden')->default(0); // Para ordenar las secciones
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('nosotros');
    }
}
