<?php

use Illuminate\Database\Seeder;

class ProyectoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */

    /*
    Sueña
    Circulo 650
    Green Concept
    Alameda Oficinas
    Ciudad Buzeta

    Ciudad Tranqueras
    Garden Macul
    Green Concept Sazie
    Marca Santiago
    Mirror

    Modal
    My Way
    Nexo
    Nice
    Plus Praxis

    Santa Elisa
    Status
    Think
    */


    public function run()
    {
        $lista_registro = array();

        $lista_registro[] = (object) array('fecha_inicio_escritura'=>'2022-11-23','id_api'=>18,'inicio_venta' => '2019-11-22','id_empresa'=>1,'id'=>7,'nombre' => 'Garden Macul','estado' => 1, 'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('fecha_inicio_escritura'=>'2022-06-15','id_api'=>11,'inicio_venta' => '2019-06-14','id_empresa'=>1,'id'=>13,'nombre' => 'Nexo','estado' => 1, 'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('fecha_inicio_escritura'=>'2023-03-15','id_api'=>15,'inicio_venta' => '2019-08-27','id_empresa'=>1,'id'=>17,'nombre' => 'Status','estado' => 1, 'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('fecha_inicio_escritura'=>'2022-08-15','id_api'=>17,'inicio_venta' => '2019-02-12','id_empresa'=>1,'id'=>2,'nombre' => 'Circulo 650','estado' => 1, 'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('fecha_inicio_escritura'=>'2022-11-15','id_api'=>28,'inicio_venta' => '2020-11-30','id_empresa'=>1,'id'=>16,'nombre' => 'Santa Elisa','estado' => 1, 'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('fecha_inicio_escritura'=>'2020-11-09','id_api'=>14,'inicio_venta' => '2018-09-14','id_empresa'=>1,'id'=>12,'nombre' => 'My Way','estado' => 1, 'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('fecha_inicio_escritura'=>'2023-12-15','id_api'=>33,'inicio_venta' => '2021-07-21','id_empresa'=>1,'id'=>19,'nombre' => 'Sueña Marin Tocornal','estado' => 1, 'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('fecha_inicio_escritura'=>'2024-03-15','id_api'=>32,'inicio_venta' => '11-08-11','id_empresa'=>1,'id'=>1,'nombre' => 'Sueña Lincoyan','estado' => 1, 'fecha_ingreso' => date('Y-m-d H:m:s'));


        $lista_registro[] = (object) array('fecha_inicio_escritura'=>'2020-09-24','id_api'=>0,'inicio_venta' => '2018-01-12','id_empresa'=>2,'id'=>8,'nombre' => 'Green Concept Sazie','estado' => 0, 'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('fecha_inicio_escritura'=>'0000-00-00','id_api'=>0,'inicio_venta' => '0000-00-00','id_empresa'=>2,'id'=>3,'nombre' => 'Green Concept','estado' => 0, 'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('fecha_inicio_escritura'=>'2023-02-27','id_api'=>0,'inicio_venta' => '2020-02-26','id_empresa'=>2,'id'=>9,'nombre' => 'Marca Santiago','estado' => 0, 'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('fecha_inicio_escritura'=>'2023-05-08','id_api'=>0,'inicio_venta' => '2020-05-07','id_empresa'=>2,'id'=>6,'nombre' => 'Ciudad Tranqueras','estado' => 0, 'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('fecha_inicio_escritura'=>'2023-02-27','id_api'=>0,'inicio_venta' => '2020-02-26','id_empresa'=>2,'id'=>5,'nombre' => 'Ciudad Buzeta','estado' => 0, 'fecha_ingreso' => date('Y-m-d H:m:s'));

        $lista_registro[] = (object) array('fecha_inicio_escritura'=>'2020-06-30','id_api'=>0,'inicio_venta' => '2016-09-07','id_empresa'=>3,'id'=>14,'nombre' => 'Nice','estado' => 1, 'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('fecha_inicio_escritura'=>'0000-00-00','id_api'=>0,'inicio_venta' => '0000-00-00','id_empresa'=>3,'id'=>4,'nombre' => 'Alameda Oficinas','estado' => 0, 'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('fecha_inicio_escritura'=>'2023-09-12','id_api'=>0,'inicio_venta' => '2020-09-11','id_empresa'=>3,'id'=>10,'nombre' => 'Mirror','estado' => 0, 'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('fecha_inicio_escritura'=>'2020-06-05','id_api'=>0,'inicio_venta' => '2017-05-19','id_empresa'=>3,'id'=>11,'nombre' => 'Modal','estado' => 0, 'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('fecha_inicio_escritura'=>'0000-00-00','id_api'=>0,'inicio_venta' => '0000-00-00','id_empresa'=>3,'id'=>15,'nombre' => 'Plus Praxis','estado' => 0, 'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('fecha_inicio_escritura'=>'0000-00-00','id_api'=>0,'inicio_venta' => '0000-00-00','id_empresa'=>3,'id'=>18,'nombre' => 'Think','estado' => 0, 'fecha_ingreso' => date('Y-m-d H:m:s'));


        foreach($lista_registro as $key => $value)
        {
            DB::table('proyecto')->insert([
                'id' => $value->id,
                'id_empresa' => $value->id_empresa,
                'id_api' => $value->id_api,
                'nombre' => $value->nombre,
                'inicio_venta' => $value->inicio_venta,
                'fecha_termino_venta' => '2023-01-01',
                'fecha_inicio_escritura' => $value->fecha_inicio_escritura, //2021-01-01 //default
                'proyeccion_meses' => '5',
                'estado' => $value->estado,
                'fecha_ingreso' => date('Y-m-d H:i:s')
            ]);
        }
    }
}
