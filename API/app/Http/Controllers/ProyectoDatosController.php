<?php

namespace App\Http\Controllers;

use App\ProyectoDatos;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

class ProyectoDatosController extends Controller
{
    public function verRegistros(Request $request)
    {
        $datos = array();
        $cant_x_pagina = 10;
        $filtros = array();

        if(!empty($request->id))
            $filtros[] = array('id',$request->id);
        if(!empty($request->id_proyecto))
            $filtros[] = array('id_proyecto',$request->id_proyecto);
        if($request->estado!='')
            $filtros[] = array('estado',$request->estado);


        /* CANTIDAD REGISTROS X PAG */

        if(!empty($request->cant_x_pagina)&&(int)$request->cant_x_pagina>0)
        {
            $cant_x_pagina = $request->cant_x_pagina;
        }

        $cant_reg = ProyectoDatos::where($filtros)->count();

        if($cant_reg >0){
            $datos['estado'] = 1;
            $datos['cantidad_registros'] = $cant_reg;
            //$datos['filtros'] = $filtros;
            $datos['request'] = $request->all();

            // Generamos la consulta
            //$datos['registros'] = $registros = ProyectoDatos::where($filtros)->paginate($cant_x_pagina);
            $datos['registros'] = $registros = ProyectoDatos::where($filtros)->get();

        }else{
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
        if(empty($request->id)||(int)$request->id==0)
        {
            $error['id'] = 'campo requerido';
            $campos_requeridos = 1;
        }


        /* CAMPOS FILTRO */
        if(!empty($request->id))
            $filtros[] = array('id',$request->id);
        if(!empty($request->id_proyecto))
            $filtros[] = array('id_proyecto',$request->id_proyecto);
        if($request->estado!='')
            $filtros[] = array('estado',$request->estado);


        if($campos_requeridos==0)
        {

            $cant_reg = ProyectoDatos::where($filtros)->count();

            if($cant_reg >0){

                // Generamos la consulta
                $registros = ProyectoDatos::where($filtros)->find($request->id);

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

    public function registrar(Request $request)
    {
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        $proyecto_datos = new ProyectoDatos();


        /* VALIDACION CAMPOS */
        if(empty($request->id_proyecto)||trim($request->id_proyecto)=='')
        {
            $error['id_proyecto'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if($request->superficie_app=='')
        {
            $error['superficie_app'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        if($request->tipologia=='')
        {
            $error['tipologia'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        if($request->orientacion=='')
        {
            $error['orientacion'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        if($request->piso=='')
        {
            $error['piso'] = 'campo requerido';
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
            $proyecto_datos->id_proyecto = $request->id_proyecto;
            $proyecto_datos->superficie_app = $request->superficie_app;
            $proyecto_datos->tipologia = $request->tipologia;
            $proyecto_datos->orientacion = $request->orientacion;
            $proyecto_datos->piso = $request->piso;
            $proyecto_datos->estado = $request->estado;

            if($proyecto_datos->save())
            {
                $datos['estado'] = 1;
                $datos['msg'] = 'Registros Creado';
                $datos['request_data'] = $request->all();
                $datos['id'] = $proyecto_datos->id;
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

    public function modificar(Request $request)
    {
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR DATOS */
        if((int)$request->id==0){
            $error['id'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        if(empty($request->id_proyecto)||trim($request->id_proyecto)=='')
        {
            $error['id_proyecto'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        if($request->superficie_app=='')
        {
            $error['superficie_app'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        if($request->tipologia=='')
        {
            $error['tipologia'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        if($request->orientacion=='')
        {
            $error['orientacion'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        if($request->piso=='')
        {
            $error['piso'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if($campos_requeridos==0)
        {

            $proyecto_datos = ProyectoDatos::find($request->id);

            if(count($proyecto_datos))
            {

                if(!empty($request->id_proyecto))
                    $proyecto_datos->id_proyecto = $request->id_proyecto;

                if(!empty($request->superficie_app))
                    $proyecto_datos->superficie_app = $request->superficie_app;
                if(!empty($request->tipologia))
                    $proyecto_datos->tipologia = $request->tipologia;
                if(!empty($request->orientacion))
                    $proyecto_datos->orientacion = $request->orientacion;
                if(!empty($request->piso))
                    $proyecto_datos->piso = $request->piso;

                if($proyecto_datos->save())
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


    public function estado(Request $request)
    {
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

            $proyecto_datos = ProyectoDatos::find($request->id);

            if(count($proyecto_datos)>0)
            {
                $proyecto_datos->estado = $request->estado;

                if($proyecto_datos->save())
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
