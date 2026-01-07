<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUnidad extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('unidad', function (Blueprint $table) {
            $table->engine = 'MyISAM';

            $table->bigIncrements('id');

            $table->bigInteger('id_proyecto');
            $table->string('nombre');
            $table->string('tipo');
            $table->string('dormitorios');
            $table->string('banos');
            $table->string('superficie_total');
            $table->string('superficie_interior');
            $table->string('superficie_terraza');
            $table->string('img_unidad');
            $table->string('img_esquicio');

            $table->integer('orden');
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
        Schema::drop('unidad');
    }
}
