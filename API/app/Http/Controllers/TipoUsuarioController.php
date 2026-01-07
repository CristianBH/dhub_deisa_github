<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\TipoUsuario;
use Illuminate\Routing\Controller;

class TipoUsuarioController extends Controller{

    public function verRegistros(Request $request){
        $datos = array();
        $filtros = array();

        if(!empty($request->id))
            $filtros[] = array('id',$request->id);
        if(!empty($request->nombre))
            $filtros[] = array('nombre','like','%'.$request->nombre.'%');
        if($request->estado!='')
            $filtros[] = array('estado',$request->estado);

        if(count($filtros)==0){
            $cant_reg = TipoUsuario::count();
        }else{
            $cant_reg = TipoUsuario::where($filtros)->count();
        }

        if($cant_reg >0){
            if(count($filtros)==0){
                $registros = TipoUsuario::orderBy('nombre', 'ASC')->get();
            }else{
                $registros = TipoUsuario::where($filtros)->orderBy('nombre', 'ASC')->get();
            }
            $datos['estado'] = 1;
            $datos['cantidad_registros'] = $cant_reg;
            $datos['filtros'] = $filtros;
            $datos['request'] = $request->all();
            $datos['registros'] = $registros;

        }else{
            $datos['registros'] = array();
            $datos['estado'] = 0;
            $datos['msg'] = 'Sin registros';
            $datos['request'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }

    public function verRegistro(Request $request){

        $datos = array();
        $filtros = array();
        $error = array();
        $campos_requeridos = 0;


        /* VALIDACION CAMPOS */
        if(empty($request->id)||(int)$request->id==0)
        {
            $error['id'] = 'campo requerido';
            $campos_requeridos = 1;
        }


        /* CAMPOS FILTRO */
        if(!empty($request->id))
            $filtros[] = array('id',$request->id);
        if(!empty($request->nombre))
            $filtros[] = array('nombre','like','%'.$request->nombre.'%');
        if($request->estado!='')
            $filtros[] = array('estado',$request->estado);


        if($campos_requeridos==0)
        {

            $cant_reg = TipoUsuario::where($filtros)->count();

            if($cant_reg >0){

                // Generamos la consulta
                $registros = TipoUsuario::where($filtros)->find($request->id);

                if($registros->count())
                {
                    $datos['estado'] = 1;
                    $datos['registros'] = $registros;
                    $datos['request'] = $request->all();

                }else{
                    $datos['estado'] = 0;
                    $datos['msg'] = 'Registro no encontrado';
                    $datos['request'] = $request->all();
                }

            }else{
                $datos['estado'] = 0;
                $datos['msg'] = 'Sin registros';
                $datos['request'] = $request->all();
            }
        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos Requeridos';
            $datos['request'] = $request->all();
            $datos['error'] = $error;
        }

        return response($datos)->header('Content-Type', 'application/json');

    }

    public function registrar(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        $tipo_usuario = new TipoUsuario();


        /* VALIDACION CAMPOS */
        if(empty($request->nombre)||trim($request->nombre)=='')
        {
            $error['nombre'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if(empty($request->estado))
        {
            $error['estado'] = 'campo requerido';
            $campos_requeridos = 1;
        }


        /* FIN - VALIDACION CAMPOS */

        if($campos_requeridos==0)
        {
            $tipo_usuario->nombre = $request->nombre;
            $tipo_usuario->estado = $request->estado;

            if($tipo_usuario->save())
            {
                $datos['estado'] = 1;
                $datos['msg'] = 'Registros Creado';
                $datos['request_data'] = $request->all();
                $datos['id'] = $tipo_usuario->id;
            }else{
                $datos['estado'] = 0;
                $datos['msg'] = 'Problemas al registrar';
                $datos['request_data'] = $request->all();
            }
        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos requeridos';
            $datos['error'] = $error;
            $datos['request_data'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }

    public function modificar(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR DATOS */
        if((int)$request->id==0){
            $error['id'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        if(empty($request->nombre)||trim($request->nombre)==''){
            $error['nombre'] = 'Campo requerido';
            $campos_requeridos = 1;
        }


        if($campos_requeridos==0)
        {

            $tipo_usuario = TipoUsuario::find($request->id);

            if(count($tipo_usuario))
            {

               if(!empty($request->nombre))
                    $tipo_usuario->nombre = $request->nombre;


                if($tipo_usuario->save())
                {
                    $datos['estado'] = 1;
                    $datos['msg'] = 'Registro Modificado';
                    $datos['request_data'] = $request->all();
                }else{
                    $datos['estado'] = 0;
                    $datos['msg'] = 'Problemas al Modificar';
                    $datos['request_data'] = $request->all();
                }
            }else{
                $datos['estado'] = 0;
                $datos['msg'] = 'Registro no existente, vuelva a intentarlo.';
                $datos['request_data'] = $request->all();
            }
        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Registro no existente, vuelva a intentarlo.';
            $datos['error'] = $error;
            $datos['request_data'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }

    public function estado(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR DATOS */
        if(empty($request->id)||(int)$request->id==0){
            $error['id'] = 'Campo requerido';
            $campos_requeridos = 1;
        }
        if($request->estado==null){
            $error['estado'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        if($campos_requeridos==0)
        {

            $tipo_usuario = TipoUsuario::find($request->id);

            if(count($tipo_usuario)>0)
            {
                    $tipo_usuario->estado = $request->estado;

                    if($tipo_usuario->save())
                    {
                        $datos['estado'] = 1;
                        $datos['msg'] = 'Registro Actualizado';
                        $datos['request'] = $request->all();
                    }else{
                        $datos['estado'] = 0;
                        $datos['msg'] = 'Problemas al actualizar el registro';
                        $datos['request'] = $request->all();
                    }
            }else{
                $datos['estado'] = 0;
                $datos['msg'] = 'Registro no existe';
                $datos['request'] = $request->all();
            }
        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos Requeridos';
            $datos['error'] = $error;
            $datos['request'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }

}
