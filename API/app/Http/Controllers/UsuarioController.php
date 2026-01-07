<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Firebase\JWT\JWT;
use App\Helpers\JwtAuth;

use App\Http\Requests;
use App\Usuario;
use App\TipoUsuario;
use Illuminate\Routing\Controller;

class UsuarioController extends Controller
{

    public function verRegistros(Request $request)
    {
        $datos = array();
        $cant_x_pagina = 10;
        $filtros = array();

        if (!empty($request->id))
            $filtros[] = array('id', $request->id);
        if (!empty($request->id_tipo_usuario))
            $filtros[] = array('id_tipo_usuario', $request->id_tipo_usuario);
        if (!empty($request->nombre))
            $filtros[] = array('nombre', 'like', '%' . $request->nombre . '%');
        if (!empty($request->apellido_paterno))
            $filtros[] = array('apellido_paterno', 'like', '%' . $request->apellido_paterno . '%');
        if (!empty($request->apellido_materno))
            $filtros[] = array('apellido_materno', 'like', '%' . $request->apellido_materno . '%');
        if (!empty($request->rut))
            $filtros[] = array('rut', 'like', '%' . $request->rut . '%');
        if (!empty($request->email))
            $filtros[] = array('email', 'like', '%' . $request->email . '%');
        if (!empty($request->direccion))
            $filtros[] = array('direccion', 'like', '%' . $request->direccion . '%');
        if (!empty($request->telefono))
            $filtros[] = array('telefono', 'like', '%' . $request->telefono . '%');
        if (!empty($request->fecha_nacimiento))
            $filtros[] = array('fecha_nacimiento', 'like', '%' . $request->fecha_nacimiento . '%');
        if (!empty($request->apellido_materno))
            $filtros[] = array('apellido_materno', 'like', '%' . $request->apellido_materno . '%');
        if (!empty($request->apellido_materno))
            $filtros[] = array('apellido_materno', 'like', '%' . $request->apellido_materno . '%');

        if (!empty($request->usuario))
            $filtros[] = array('usuario', 'like', '%' . $request->usuario . '%');
        if (!empty($request->token_reset))
            $filtros[] = array('token_reset', $request->token_reset);
        if (!empty($request->token))
            $filtros[] = array('token', $request->token);
        if (!empty($request->estado_reset))
            $filtros[] = array('estado_reset', $request->estado_reset);
        if (!empty($request->estado))
            $filtros[] = array('estado', $request->estado);


        /* CANTIDAD REGISTROS X PAG */

        if (!empty($request->cant_x_pagina) && (int)$request->cant_x_pagina > 0) {
            $cant_x_pagina = $request->cant_x_pagina;
        }
        /*
        $filtros = array(
            //array('nombre','bb'),
            //array('apellido','baeza')
        );
        */

        $cant_reg = Usuario::count();

        if ($cant_reg > 0) {
            $datos['estado'] = 1;
            $datos['cantidad_registros'] = $cant_reg;
            //$datos['filtros'] = $filtros;
            $datos['request'] = $request->all();

            // Generamos la consulta
            //$datos['registros'] = $usuarios = Usuario::with('tipo_usuario')->where($filtros)->paginate($cant_x_pagina);
            $datos['registros'] = $usuarios = Usuario::with('tipo_usuario')->where($filtros)->get();


        } else {
            $datos['estado'] = 0;
            $datos['msg'] = 'Sin registros';
            $datos['request'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }

    public function verRegistro(Request $request)
    {

        $datos = array();
        $filtros = array();
        $error = array();
        $campos_requeridos = 0;


        /* VALIDACION CAMPOS */
        if (empty($request->id) || (int)$request->id == 0) {
            $error['id'] = 'campo requerido';
            $campos_requeridos = 1;
        }


        /* CAMPOS FILTRO */
        if (!empty($request->id))
            $filtros[] = array('id', $request->id);
        if (!empty($request->id_tipo_usuario))
            $filtros[] = array('id_tipo_usuario', $request->id_tipo_usuario);
        if (!empty($request->nombre))
            $filtros[] = array('nombre', 'like', '%' . $request->nombre . '%');
        if (!empty($request->apellido_paterno))
            $filtros[] = array('apellido_paterno', 'like', '%' . $request->apellido_paterno . '%');
        if (!empty($request->apellido_materno))
            $filtros[] = array('apellido_materno', 'like', '%' . $request->apellido_materno . '%');
        if (!empty($request->rut))
            $filtros[] = array('rut', 'like', '%' . $request->rut . '%');
        if (!empty($request->email))
            $filtros[] = array('email', 'like', '%' . $request->email . '%');
        if (!empty($request->direccion))
            $filtros[] = array('direccion', 'like', '%' . $request->direccion . '%');
        if (!empty($request->telefono))
            $filtros[] = array('telefono', 'like', '%' . $request->telefono . '%');
        if (!empty($request->fecha_nacimiento))
            $filtros[] = array('fecha_nacimiento', 'like', '%' . $request->fecha_nacimiento . '%');
        if (!empty($request->apellido_materno))
            $filtros[] = array('apellido_materno', 'like', '%' . $request->apellido_materno . '%');
        if (!empty($request->apellido_materno))
            $filtros[] = array('apellido_materno', 'like', '%' . $request->apellido_materno . '%');

        if (!empty($request->usuario))
            $filtros[] = array('usuario', 'like', '%' . $request->usuario . '%');
        if (!empty($request->token_reset))
            $filtros[] = array('token_reset', $request->token_reset);
        if (!empty($request->token))
            $filtros[] = array('token', $request->token);
        if (!empty($request->estado_reset))
            $filtros[] = array('estado_reset', $request->estado_reset);
        if (!empty($request->estado))
            $filtros[] = array('estado', $request->estado);


        if ($campos_requeridos == 0) {

            $cant_reg = Usuario::count();

            if ($cant_reg > 0) {

                // Generamos la consulta
                //$registros = Usuario::with('tipo_usuario')->with('persona')->where($filtros)->find($request->id);
                $registros = Usuario::with('tipo_usuario')->where($filtros)->find($request->id);

                if ($registros->count()) {
                    $datos['estado'] = 1;
                    $datos['registros'] = $registros;
                    $datos['request'] = $request->all();

                } else {
                    $datos['estado'] = 0;
                    $datos['msg'] = 'Registro no encontrado';
                    $datos['request'] = $request->all();
                }

            } else {
                $datos['estado'] = 0;
                $datos['msg'] = 'Sin registros';
                $datos['request'] = $request->all();
            }
        } else {
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos Requeridos';
            $datos['request'] = $request->all();
            $datos['error'] = $error;
        }

        return response($datos)->header('Content-Type', 'application/json');

    }

    public function registrar(Request $request)
    {
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        $usuario = new Usuario();


        /* VALIDACION CAMPOS */
        if (empty($request->id_tipo_usuario) || (int)$request->id_tipo_usuario == 0) {
            //$error['id_tipo_usuario'] = 'campo requerido';
            //$campos_requeridos = 1;

            $request->id_tipo_usuario = 2; // USUARIO WEB POR DEFECTO
        }

        if (empty($request->nombre) || trim($request->nombre) == '') {
            $error['nombre'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->apellido_paterno) || trim($request->apellido_paterno) == '') {
            $error['apellido_paterno'] = 'campo requerido';
            $campos_requeridos = 1;
        }


        if (empty($request->apellido_materno) || trim($request->apellido_materno) == '') {
            $error['apellido_materno'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->rut) || trim($request->rut) == '') {
            $error['rut'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->email) || trim($request->email) == '') {
            $error['email'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->direccion) || trim($request->direccion) == '') {
            $error['direccion'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->telefono) || trim($request->telefono) == '') {
            $error['telefono'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->fecha_nacimiento) || trim($request->fecha_nacimiento) == '') {
            $error['fecha_nacimiento'] = 'campo requerido';
            $campos_requeridos = 1;
        }


        if (empty($request->usuario) || trim($request->usuario) == '') {
            $error['usuario'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->password) || trim($request->password) == '') {
            $error['password'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->estado)) {
            $error['estado'] = 'campo requerido';
            $campos_requeridos = 1;
        }


        /* FIN - VALIDACION CAMPOS */

        if ($campos_requeridos == 0) {

            /* VALIDAR SI EL CORREO YA EXISTE */

            $validar_email = Usuario::where('email', $request->email)->get()->count();
            $validar_usuario = Usuario::where('usuario', $request->usuario)->get()->count();

            $validar_usuario_existente = $validar_email + $validar_usuario;

            if ($validar_usuario_existente) {
                $datos['estado'] = 2;
                if ($validar_email)
                    $datos['msg'] = 'Usuario ya existes, intente con otro correo';

                if ($validar_usuario)
                    $datos['msg'] = 'Usuario ya existes, intente con otro usuario';

                $datos['validar_email'] = $validar_email > 0 ? $validar_email : 0;
                $datos['validar_usuario'] = $validar_usuario > 0 ? $validar_usuario : 0;
                $datos['request_data'] = $request->all();
            } else {


                /* FIN - VALIDAR SI EL CORREO YA EXISTE */

                $usuario->id_tipo_usuario = $request->id_tipo_usuario;
                $usuario->nombre = $request->nombre;
                $usuario->apellido_paterno = $request->apellido_paterno;
                $usuario->apellido_materno = $request->apellido_materno;
                $usuario->rut = $request->rut;
                $usuario->email = $request->email;
                $usuario->direccion = $request->direccion;
                $usuario->telefono = $request->telefono;
                $usuario->fecha_nacimiento = $request->fecha_nacimiento;
                $usuario->usuario = $request->usuario;
                $usuario->password = encrypt($request->password);
                $usuario->token = encrypt(uniqid());
                $usuario->estado = $request->estado;

                if ($usuario->save()) {
                    $datos['estado'] = 1;
                    $datos['msg'] = 'Registros Creado';
                    $datos['request_data'] = $request->all();
                } else {
                    $datos['estado'] = 0;
                    $datos['msg'] = 'Problemas al registrar';
                    $datos['request_data'] = $request->all();
                }
            }
        } else {
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos requeridos';
            $datos['error'] = $error;
            $datos['request_data'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }

    public function modificar(Request $request)
    {
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR DATOS */

        if (empty($request->id_tipo_usuario) || (int)$request->id_tipo_usuario == 0) {
            $error['id_tipo_usuario'] = 'campo requerido';
            $campos_requeridos = 1;
        }


        if (empty($request->nombre) || trim($request->nombre) == '') {
            $error['nombre'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->apellido_paterno) || trim($request->apellido_paterno) == '') {
            $error['apellido_paterno'] = 'campo requerido';
            $campos_requeridos = 1;
        }


        if (empty($request->apellido_materno) || trim($request->apellido_materno) == '') {
            $error['apellido_materno'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->rut) || trim($request->rut) == '') {
            $error['rut'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        /*
        if (empty($request->email) || trim($request->email) == '') {
            $error['email'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        */

        if (empty($request->direccion) || trim($request->direccion) == '') {
            $error['direccion'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->telefono) || trim($request->telefono) == '') {
            $error['telefono'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if (empty($request->fecha_nacimiento) || trim($request->fecha_nacimiento) == '') {
            $error['fecha_nacimiento'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        /*
        if (empty($request->usuario) || trim($request->usuario) == '') {
            $error['usuario'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        */

        if ($campos_requeridos == 0) {

            $usuario = Usuario::find($request->id);

            if (count($usuario)) {

                if (!empty($request->id_tipo_usuario))
                    $usuario->id_tipo_usuario = $request->id_tipo_usuario;
                if (!empty($request->nombre))
                    $usuario->nombre = $request->nombre;
                if (!empty($request->apellido_paterno))
                    $usuario->apellido_paterno = $request->apellido_paterno;
                if (!empty($request->apellido_materno))
                    $usuario->apellido_materno = $request->apellido_materno;
                if (!empty($request->rut))
                    $usuario->rut = $request->rut;
                if (!empty($request->email))
                    $usuario->email = $request->email;
                if (!empty($request->direccion))
                    $usuario->direccion = $request->direccion;
                if (!empty($request->telefono))
                    $usuario->telefono = $request->telefono;
                if (!empty($request->fecha_nacimiento))
                    $usuario->fecha_nacimiento = $request->fecha_nacimiento;
                if (!empty($request->usuario))
                    $usuario->usuario = $request->usuario;

                if ($usuario->save()) {
                    $datos['estado'] = 1;
                    $datos['msg'] = 'Registro Modificado';
                    $datos['request_data'] = $request->all();
                } else {
                    $datos['estado'] = 0;
                    $datos['msg'] = 'Problemas al Modificar';
                    $datos['request_data'] = $request->all();
                }
            } else {
                $datos['estado'] = 0;
                $datos['msg'] = 'Registro no existente, vuelva a intentarlo.';
                $datos['request_data'] = $request->all();
            }
        } else {
            $datos['estado'] = 0;
            $datos['msg'] = 'Registro no existente, vuelva a intentarlo.';
            $datos['error'] = $error;
            $datos['request_data'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }

    public function modificarClave(Request $request)
    {
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR DATOS */

        if (empty($request->password) || trim($request->password) == '') {
            $error['password'] = 'Campo requerido';
            $campos_requeridos = 1;
        }
        if ((int)$request->id == 0) {
            $error['id'] = 'Campo requerido';
            $campos_requeridos = 1;
        }


        if ($campos_requeridos == 0) {

            $usuario = Usuario::find($request->id);

            if (count($usuario)) {
                if (!empty($request->password))
                    $usuario->password = encrypt($request->password);


                if ($usuario->save()) {
                    $datos['estado'] = 1;
                    $datos['msg'] = 'Registro Modificado';
                    $datos['request_data'] = $request->all();
                } else {
                    $datos['estado'] = 0;
                    $datos['msg'] = 'Problemas al Modificar';
                    $datos['request_data'] = $request->all();
                }
            } else {
                $datos['estado'] = 0;
                $datos['msg'] = 'Registro no existente, vuelva a intentarlo.';
                $datos['request_data'] = $request->all();
            }
        } else {
            $datos['estado'] = 0;
            $datos['msg'] = 'Registro no existente, vuelva a intentarlo.';
            $datos['error'] = $error;
            $datos['request_data'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }

    public function estado(Request $request)
    {
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR DATOS */
        if (empty($request->id) || (int)$request->id == 0) {
            $error['id'] = 'Campo requerido';
            $campos_requeridos = 1;
        }
        if ($request->estado == null) {
            $error['estado'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        if ($campos_requeridos == 0) {

            $usuario = Usuario::find($request->id);

            if (count($usuario) > 0) {
                $usuario->estado = $request->estado;

                if ($usuario->save()) {
                    $datos['estado'] = 1;
                    $datos['msg'] = 'Registro Actualizado';
                    $datos['request'] = $request->all();
                } else {
                    $datos['estado'] = 0;
                    $datos['msg'] = 'Problemas al actualizar el registro';
                    $datos['request'] = $request->all();
                }

            } else {
                $datos['estado'] = 0;
                $datos['msg'] = 'Registro no existe';
                $datos['request'] = $request->all();
            }
        } else {
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos Requeridos';
            $datos['error'] = $error;
            $datos['request'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }

    public function login(Request $request)
    {

        $jwt = new JwtAuth();

        $datos = $jwt->login($request->user, $request->pass);

        return response($datos)->header('Content-Type', 'application/json');

    }

    public function loginAdmin(Request $request)
    {

        $jwt = new JwtAuth();

        $datos = $jwt->loginAdmin($request->user);

        return response($datos)->header('Content-Type', 'application/json');

    }

    public function cambiarClave(Request $request){//en uso

        $datos = array();
        $filtros = array();

        $filtros[] = array('token_reset', $request->token);

        $estado = Usuario::where($filtros)->count();
        if($estado>0){
            $pass_new = encrypt($request->password);
            
            $registro = Usuario::where($filtros)->update([
             'token_reset' => '',
             'password'    => $pass_new
            ]);
            //$registro = Usuario::where($filtros)->get();
            $datos['estado'] = 1;
            $datos['msg'] = 'Contraseña cambiada';
        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Token caducado';

        }
        return response($datos)->header('Content-type','application/json');
    }
    public function resetClave(Request $request){//en uso

        $datos = array();
        $filtros = array();

        $filtros[] = array('email', $request->email);
        $filtros[] = array('usuario', $request->usuario);

        $estado = Usuario::where($filtros)->count();
        if($estado>0){
            $token_nuevo = md5(date("Y-m-d H:i:s"));
            $registro = Usuario::where($filtros)->update(["token_reset" => $token_nuevo]);
            //$registro = Usuario::where($filtros)->get();
            $datos['token_nuevo'] = $token_nuevo;
            $datos['estado'] = 1;
            $datos['msg'] = 'Usuario registrado';
        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Usuario no registrado';

        }

        return response($datos)->header('Content-type','application/json');

    }


    public function enviarCorreoClave($nombre,$email,$telefono,$password)
    {
        // Varios destinatarios
        $para  = $email; // atención a la coma
        $para .= 'info@bhstudios.com';

        // título
        $titulo = 'Recuperación de clave - Web';

        // mensaje
        $mensaje = '
            <html>
            <head>
              <title>Recuperar Clave Web</title>
            </head>
            <body>
              <p>Recuperar Clave Web</p>
              <table>
                <tr>
                  <td>Nombre:</td>
                  <td>'.$nombre.'</td>
                </tr>
                <tr>
                  <td>Email:</td>
                  <td>'.$email.'</td>
                </tr>
                <tr>
                  <td>Teléfono:</td>
                  <td>'.$telefono.'</td>
                </tr>
                <tr>
                  <td>Password:</td>
                  <td>'.decrypt($password).'</td>
                </tr>
              </table>
            </body>
            </html>
            ';

        // Para enviar un correo HTML, debe establecerse la cabecera Content-type
        $cabeceras  = 'MIME-Version: 1.0' . "\r\n";
        $cabeceras .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

        // Cabeceras adicionales
        $cabeceras .= 'To: '.$nombre.' <'.$email.'>' . "\r\n";
        $cabeceras .= 'From: Web <info@bhstudios.com>' . "\r\n";
        //$cabeceras .= 'Cc: birthdayarchive@example.com' . "\r\n";
        //$cabeceras .= 'Bcc: birthdaycheck@example.com' . "\r\n";

        // Enviarlo
        if(mail($para, $titulo, $mensaje, $cabeceras)){
            return 1;
        }else{
            return 0;
        }
    }

    public function loginWeb(Request $request)
    {

        $jwt = new JwtAuth();

        $datos = $jwt->login_web($request->email, $request->pass);

        return response($datos)->header('Content-Type', 'application/json');

    }

    public function validarUsuario(Request $request)
    {
        $datos = array();

        $datos['estado'] = Usuario::where('usuario', $request->usuario)->get()->count();

        return response($datos)->header('Content-Type', 'application/json');
    }

    public function validarEmail(Request $request)
    {
        $datos = array();

        $datos['estado'] = Usuario::where('email', $request->email)->get()->count();

        return response($datos)->header('Content-Type', 'application/json');
    }

}
