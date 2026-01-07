<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClaveApiSeeder extends Seeder
{
    /**
     * Ejecuta el seeder para poblar la tabla clave_api con datos de prueba.
     */
    public function run()
    {
        $lista_registro = array();
        $lista_registro[] = (object) array(
            'id' => 1,
            'clave' => md5(uniqid('api_', true)),
            'descripcion' => 'Clave API de prueba para integraciones',
            'ip_permitida' => null,
            'fecha_expiracion' => null,
            'estado' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        foreach ($lista_registro as $key => $value) {
            DB::table('clave_api')->insert([
                'id' => $value->id,
                'clave' => $value->clave,
                'descripcion' => $value->descripcion,
                'ip_permitida' => $value->ip_permitida,
                'fecha_expiracion' => $value->fecha_expiracion,
                'estado' => $value->estado,
                'created_at' => $value->created_at,
                'updated_at' => $value->updated_at,
            ]);
        }
    }
}