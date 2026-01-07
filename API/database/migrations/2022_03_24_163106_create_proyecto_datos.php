<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProyectoDatos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('proyecto_datos', function (Blueprint $table) {

            $table->engine = 'MyISAM';

            $table->bigIncrements('id');
            $table->bigInteger('id_proyecto');

            $table->decimal('superficie_app',64,2);
            $table->string('tipologia');
            $table->string('orientacion');
            $table->integer('piso');

            $table->integer('estado');
            $table->timestamp('fecha_ingreso');
            $table->dateTime('fecha_modificacion')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('proyecto_datos');
    }
}
