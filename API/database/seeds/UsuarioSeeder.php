<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;


class UsuarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $lista_registro = array();
        $lista_registro[] = (object) array(
            'id' => 1,
            'id_tipo_usuario' => 1,
            'nombre' => 'admin',
            'apellido_paterno' => 'admin',
            'apellido_materno' => 'admin',
            'rut' => '19',
            'email' => 'paul@bhstudios.com',
            'direccion' => 'Providencia',
            'telefono' => '+5622360366',
            'fecha_nacimiento' => '1985-08-21',
            'usuario' => 'admin',
            'password' => encrypt('1234'),
            'token_reset' => md5(uniqid()),
            'token' => md5(uniqid()),
            'estado_reset' => 0,
            'estado' => 1,
            'fecha_ingreso' => date('Y-m-d H:m:s')
        );
        $lista_registro[] = (object) array(
            'id' => 2,
            'id_tipo_usuario' => 2,
            'nombre' => 'usuario',
            'apellido_paterno' => 'usuario',
            'apellido_materno' => 'usuario',
            'rut' => '19',
            'email' => 'paul@bhstudios.com',
            'direccion' => 'Providencia',
            'telefono' => '+5622360366',
            'fecha_nacimiento' => '1985-08-21',
            'usuario' => 'usuario',
            'password' => encrypt('1234'),
            'token_reset' => md5(uniqid()),
            'token' => md5(uniqid()),
            'estado_reset' => 0,
            'estado' => 1,
            'fecha_ingreso' => date('Y-m-d H:m:s')
        );


        foreach($lista_registro as $key => $value)
        {
            DB::table('usuario')->insert([
                'id' => $value->id,
                'id_tipo_usuario' => $value->id_tipo_usuario,
                'nombre' => $value->nombre,
                'apellido_paterno' => $value->apellido_paterno,
                'apellido_materno' => $value->apellido_materno,
                'rut' => $value->rut,
                'email' => $value->email,
                'direccion' => $value->direccion,
                'telefono' => $value->telefono,
                'fecha_nacimiento' => $value->fecha_nacimiento,
                'usuario' => $value->usuario,
                'password' => $value->password,
                'token_reset' => $value->token_reset,
                'token' =>$value->token,
                'estado_reset' => $value->estado_reset,
                'estado' => $value->estado,
                'fecha_ingreso' => $value->fecha_ingreso
            ]);
        }


    }
}
