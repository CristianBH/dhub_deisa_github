<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateClaveApi extends Migration
{
    /**
     * Ejecutar las migraciones.
     * Crea la tabla 'clave_api' para almacenar claves de API que consumen rutas del sistema.
     */
    public function up()
    {
        Schema::create('clave_api', function (Blueprint $table) {
            $table->engine = 'MyISAM';

            $table->bigIncrements('id');
            $table->string('clave')->unique();
            $table->string('descripcion')->nullable();
            $table->string('ip_permitida')->nullable();
            $table->dateTime('fecha_expiracion')->nullable();
            $table->integer('estado');
            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Revertir las migraciones.
     */
    public function down()
    {
        Schema::drop('clave_api');
    }
}