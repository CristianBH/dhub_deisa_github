<?php

namespace App\Http\Controllers;

use App\Empresa;
use App\Proyecto;
use App\UnidadAsignada;
use Illuminate\Http\Request;

use App\Http\Requests;

class EmpresaController extends Controller
{
    public function verRegistros(Request $request)
    {
        $datos = array();
        $cant_x_pagina = 10;
        $filtros = array();

        if(!empty($request->id))
            $filtros[] = array('id',$request->id);
        if(!empty($request->nombre))
            $filtros[] = array('nombre','like','%'.$request->nombre.'%');
        if($request->estado!='')
            $filtros[] = array('estado',$request->estado);


        /* CANTIDAD REGISTROS X PAG */

        if(!empty($request->cant_x_pagina)&&(int)$request->cant_x_pagina>0)
        {
            $cant_x_pagina = $request->cant_x_pagina;
        }


        /*
        $filtros = array(
            //array('nombre','bb'),
            //array('apellido','baeza')
        );
        */

        $cant_reg = Empresa::where($filtros)->count();

        if($cant_reg >0){
            $datos['estado'] = 1;
            $datos['cantidad_registros'] = $cant_reg;
            //$datos['filtros'] = $filtros;
            $datos['request'] = $request->all();

            // Generamos la consulta
            //$datos['registros'] = $registros = Empresa::where($filtros)->paginate($cant_x_pagina);
            $datos['registros'] = $registros = Empresa::where($filtros)->OrderBy('orden', 'asc')->get();

        }else{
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

            $cant_reg = Empresa::where($filtros)->count();

            if($cant_reg >0){

                // Generamos la consulta
                $registros = Empresa::where($filtros)->find($request->id);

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

        $registro = new Empresa();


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
            $registro->nombre = $request->nombre;
            $registro->estado = $request->estado;

            if($registro->save())
            {
                $datos['estado'] = 1;
                $datos['msg'] = 'Registros Creado';
                $datos['request_data'] = $request->all();
                $datos['id'] = $registro->id;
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

        if(empty($request->nombre)||trim($request->nombre)==''){
            $error['nombre'] = 'Campo requerido';
            $campos_requeridos = 1;
        }


        if($campos_requeridos==0)
        {

            $registro = Empresa::find($request->id);

            if(count($registro))
            {

                if(!empty($request->nombre))
                    $registro->nombre = $request->nombre;


                if($registro->save())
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

            $registro = Empresa::find($request->id);

            if(count($registro)>0)
            {
                $registro->estado = $request->estado;

                if($registro->save())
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

    public function empresasBroker(Request $request){
        $datos = array();

        $query = Empresa::where('estado', 1);

        if(empty($request->id_usuario)){
            // Si no viene id_usuario, mostrar todas las empresas
            $empresas = $query->get();
        }else{
            // Obtener empresas de las unidades asignadas al usuario
            $registros = UnidadAsignada::where('estado', 1)
                                        ->whereIn('id_usuario', [$request->id_usuario])
                                        ->with(['unidad.proyecto'])
                                        ->get();

            $empresas_ids = [];
            foreach($registros as $key => $value){
                if($value->unidad && $value->unidad->proyecto && !in_array($value->unidad->proyecto->id_empresa, $empresas_ids)){
                    $empresas_ids[] = $value->unidad->proyecto->id_empresa;
                }
            }

            $empresas = $query->whereIn('id', $empresas_ids)->get();
        }

        $datos['estado'] = 1;
        $datos['request'] = $request->all();
        $datos['registros'] = $empresas;

        return response($datos)->header('Content-Type', 'application/json');
    }
}
