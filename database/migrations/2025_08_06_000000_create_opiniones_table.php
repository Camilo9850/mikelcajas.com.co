<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOpinionesTable extends Migration
{
    public function up()
    {
        Schema::create('opiniones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idproducto');
            $table->unsignedBigInteger('idusuario');
            $table->tinyInteger('calificacion')->unsigned(); // 1-5 estrellas
            $table->text('comentario');
            $table->timestamps();

            $table->foreign('idproducto')->references('idproducto')->on('productos')->onDelete('cascade');
            $table->foreign('idusuario')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('opiniones');
    }
}
