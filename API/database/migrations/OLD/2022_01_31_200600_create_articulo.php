<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateArticulo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('articulo', function (Blueprint $table) {
            $table->engine = 'MyISAM';

            $table->bigIncrements('id');
            $table->string('art_cat')->nullable();
            $table->string('empresas_holding_grupos_inmob')->nullable();
            $table->string('estados_articulos')->nullable();
            $table->string('numero_de_serie')->nullable();
            $table->string('numero_de_lote')->nullable();
            $table->string('moneda_precio_lista')->nullable();
            $table->string('precio_lista_original')->nullable();
            $table->string('precio_minimo_inmobiliaria')->nullable();
            $table->string('precio_lista')->nullable();
            $table->string('precio_inmobiliaria')->nullable();
            $table->string('descto_autorizado')->nullable();
            $table->string('pctg_descto_autorizado')->nullable();
            $table->string('precio_venta')->nullable();
            $table->string('numero_de_lote_extendido')->nullable();
            $table->string('modelo')->nullable();
            $table->string('tipo')->nullable();
            $table->string('sup_construida')->nullable();
            $table->string('sup_terreno')->nullable();
            $table->string('ubicacion')->nullable();
            $table->string('manzana_o_lote')->nullable();
            $table->string('piso')->nullable();
            $table->string('cant_pisos')->nullable();
            $table->string('cant_dormitorios')->nullable();
            $table->string('cant_escritorios')->nullable();
            $table->string('cant_banos')->nullable();
            $table->string('orientacion')->nullable();
            $table->string('linea')->nullable();
            $table->string('sup_interior')->nullable();
            $table->string('sup_terraza')->nullable();
            $table->string('sup_terraza_azotea')->nullable();
            $table->string('sup_jardin')->nullable();
            $table->string('sup_util')->nullable();
            $table->string('sup_servidumbre')->nullable();
            $table->string('sup_zona_proteccion')->nullable();
            $table->string('sup_loggia')->nullable();
            $table->string('sup_total_sin_azotea_ni_jardin')->nullable();
            $table->string('sup_total')->nullable();
            $table->string('url_dibujo1')->nullable();
            $table->string('url_dibujo2')->nullable();
            $table->string('cliente')->nullable();
            $table->string('vta_lin')->nullable();
            $table->string('id_broker_bloq')->nullable();
            $table->string('secundario_en_grupo')->nullable();
            $table->string('secundario_en_uso_y_goce')->nullable();
            $table->string('rol')->nullable();
            $table->string('poligono')->nullable();
            $table->string('extension_articulos_datos_adicionales')->nullable();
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
        Schema::drop('articulo');
    }
}
