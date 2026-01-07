<?php

use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TipoUsuarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {


        $lista_registro = array();
        $lista_registro[] = (object) array('id'=>1,'nombre' => 'Administrador','estado' => 1, 'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>2,'nombre' => 'Usuario','estado' => 1, 'fecha_ingreso' => date('Y-m-d H:m:s'));


        foreach($lista_registro as $key => $value)
        {
            DB::table('tipo_usuario')->insert([
                'id' => $value->id,
                'nombre' => $value->nombre,
                'estado' => $value->estado,
                'fecha_ingreso' => date('Y-m-d H:i:s')
            ]);
        }

    }
}
