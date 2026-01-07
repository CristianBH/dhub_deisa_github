<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProyecto extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::create('proyecto', function (Blueprint $table) {
            $table->engine = 'MyISAM';

            $table->bigIncrements('id');
            $table->bigInteger('id_empresa');
            $table->bigInteger('id_api');

            $table->string('nombre');
            $table->string('inicio_venta')->nullable();
            $table->string('fecha_termino_venta')->nullable();
            $table->string('fecha_inicio_escritura')->nullable();
            $table->string('proyeccion_meses')->nullable();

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
        Schema::drop('proyecto');
    }
}
