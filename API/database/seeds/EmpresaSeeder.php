<?php

use Illuminate\Database\Seeder;

class EmpresaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $lista_registro = array();
        $lista_registro[] = (object) array('id'=>1,'nombre' => 'Santolaya','estado' => 1, 'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>2,'nombre' => 'Deisa','estado' => 1, 'fecha_ingreso' => date('Y-m-d H:m:s'));
        $lista_registro[] = (object) array('id'=>3,'nombre' => 'Stitchkin','estado' => 1, 'fecha_ingreso' => date('Y-m-d H:m:s'));


        foreach($lista_registro as $key => $value)
        {
            DB::table('empresa')->insert([
                'id' => $value->id,
                'nombre' => $value->nombre,
                'estado' => $value->estado,
                'fecha_ingreso' => date('Y-m-d H:i:s')
            ]);
        }
    }
}
