<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUnidad09022022 extends Migration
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
            $table->string('numeto_depto');
            $table->string('tipologia')->nullable();
            $table->string('tipo')->nullable();
            $table->string('numero_bod')->nullable();
            $table->string('numero_estac')->nullable();
            $table->string('nombre_cliente')->nullable();
            $table->decimal('precio_uf',8,2)->nullable();
            $table->decimal('uf_mt2',8,2)->nullable();



            $table->integer('precio_lista_original')->nullable();
            $table->integer('precio_minimo_inmobiliaria')->nullable();
            $table->integer('precio_inmobiliaria')->nullable();
            $table->integer('precio_lista')->nullable();

            $table->string('estado_texto')->nullable();
            $table->integer('piso')->nullable();
            $table->integer('dormitorio')->nullable();
            $table->integer('bano')->nullable();
            $table->string('orientacion')->nullable();
            $table->decimal('sup_interio',8,2)->nullable();
            $table->decimal('sup_terraza',8,2)->nullable();
            $table->decimal('sup_jardin',8,2)->nullable();
            $table->decimal('sup_azotea',8,2)->nullable();
            $table->decimal('sup_util',8,2)->nullable();
            $table->decimal('sup_loggia',8,2)->nullable();
            $table->decimal('sup_total',8,2)->nullable();



            $table->decimal('abono_fecha_uf',8,2)->nullable();
            $table->decimal('abono_cuenta_corriente_uf',8,2)->nullable();
                $table->decimal('contra_oferta_uf',8,2)->nullable();
                $table->decimal('contra_promesa_uf',8,2)->nullable();
                $table->decimal('cuota_cheque_uf',8,2)->nullable();
            $table->decimal('cuota_uf',8,2)->nullable();
            $table->decimal('ahorro_uf',8,2)->nullable();
                $table->decimal('subsidio_uf',8,2)->nullable();
            $table->decimal('directo_escritura_uf',8,2)->nullable();
            $table->decimal('credito_uf',8,2)->nullable();
            $table->decimal('pago_credito_hip_uf',8,2)->nullable();
            
            $table->date('fecha_reserva')->nullable();
            $table->date('fecha_promesa')->nullable();
                $table->date('fecha_vencimineto_promesa')->nullable();
            $table->date('fecha_escritura')->nullable();
            $table->date('fecha_entrega')->nullable();
            $table->integer('estado_unidad');
            $table->integer('estado_nuevo');
            $table->integer('estado_sincro');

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
