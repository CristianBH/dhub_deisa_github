<?php

use Illuminate\Database\Seeder;

class EstadoUnidadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $lista_registro = array();
        $lista_registro[] = (object) array('id'=>1,'nombre' => 'Disponible','estado' => 1, 'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>2,'nombre' => 'Reservado','estado' => 1, 'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>3,'nombre' => 'Promesado','estado' => 1, 'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>4,'nombre' => 'Escriturada','estado' => 1, 'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>5,'nombre' => 'Reserva Firmada','estado' => 1, 'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>6,'nombre' => 'Reserva Aprobada','estado' => 1, 'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>7,'nombre' => 'Bloqueado Broker','estado' => 1, 'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>8,'nombre' => 'Pre-Reservado Broker','estado' => 1, 'fecha_ingreso' => date('Y-m-d H:m:s'));


        foreach($lista_registro as $key => $value)
        {
            DB::table('estado_unidad')->insert([
                'id' => $value->id,
                'nombre' => $value->nombre,
                'estado' => $value->estado,
                'fecha_ingreso' => date('Y-m-d H:i:s')
            ]);
        }
    }
}
