<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use App\ProyectoMeta;
use App\Proyecto;

class ProyectoMetaController extends Controller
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
        if(!empty($request->mes))
            $filtros[] = array('mes',$request->mes);
        if(!empty($request->ano))
            $filtros[] = array('ano',$request->ano);
        if($request->estado!='')
            $filtros[] = array('estado',$request->estado);


        /* CANTIDAD REGISTROS X PAG */

        if(!empty($request->cant_x_pagina)&&(int)$request->cant_x_pagina>0)
        {
            $cant_x_pagina = $request->cant_x_pagina;
        }

        $cant_reg = ProyectoMeta::where($filtros)->count();

        if($cant_reg >0){
            $datos['estado'] = 1;
            $datos['cantidad_registros'] = $cant_reg;
            //$datos['filtros'] = $filtros;
            $datos['request'] = $request->all();

            // Generamos la consulta
            //$datos['registros'] = $registros = ProyectoMeta::where($filtros)->paginate($cant_x_pagina);
            $datos['registros'] = $registros = ProyectoMeta::where($filtros)->get();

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
        if(!empty($request->mes))
            $filtros[] = array('mes',$request->mes);
        if(!empty($request->ano))
            $filtros[] = array('ano',$request->ano);
        if($request->estado!='')
            $filtros[] = array('estado',$request->estado);


        if($campos_requeridos==0)
        {

            $cant_reg = ProyectoMeta::where($filtros)->count();

            if($cant_reg >0){

                // Generamos la consulta
                $registros = ProyectoMeta::where($filtros)->find($request->id);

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

        $proyecto_meta = new ProyectoMeta();


        /* VALIDACION CAMPOS */
        if(empty($request->id_proyecto)||trim($request->id_proyecto)=='')
        {
            $error['id_proyecto'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        if($request->cantidad=='')
        {
            $error['cantidad'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if(empty($request->mes))
        {
            $error['mes'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if(empty($request->ano))
        {
            $error['ano'] = 'campo requerido';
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
            $proyecto_meta->id_proyecto = $request->id_proyecto;
            $proyecto_meta->cantidad = $request->cantidad;
            $proyecto_meta->mes = $request->mes;
            $proyecto_meta->ano = $request->ano;            
            $proyecto_meta->estado = $request->estado;

            if($proyecto_meta->save())
            {
                $datos['estado'] = 1;
                $datos['msg'] = 'Registros Creado';
                $datos['request_data'] = $request->all();
                $datos['id'] = $proyecto_meta->id;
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
        if($request->cantidad=='')
        {
            $error['cantidad'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if(empty($request->mes))
        {
            $error['mes'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if(empty($request->ano))
        {
            $error['ano'] = 'campo requerido';
            $campos_requeridos = 1;
        }


        if($campos_requeridos==0)
        {

            $proyecto_meta = ProyectoMeta::find($request->id);

            if(count($proyecto_meta))
            {

                if(!empty($request->id_proyecto))
                $proyecto_meta->id_proyecto = $request->id_proyecto;
                if(!empty($request->cantidad))
                $proyecto_meta->cantidad = $request->cantidad;
                if(!empty($request->mes))
                $proyecto_meta->mes = $request->mes;
                if(!empty($request->ano))
                $proyecto_meta->ano = $request->ano;     


                if($proyecto_meta->save())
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

    public function ingresarModificar(Request $request)
    {
        $datos = array();
        $error = array();
        $filtros = array();
        $campos_requeridos = 0;

        /* VALIDAR DATOS */
        if(empty($request->id_proyecto)||trim($request->id_proyecto)=='')
        {
            $error['id_proyecto'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        if($request->cantidad=='')
        {
            $error['cantidad'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if(empty($request->mes))
        {
            $error['mes'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if(empty($request->ano))
        {
            $error['ano'] = 'campo requerido';
            $campos_requeridos = 1;
        }


        if($campos_requeridos==0)
        {

           
                if(!empty($request->id_proyecto))
                $filtros[] = array('id_proyecto',$request->id_proyecto);
                if(!empty($request->mes))
                $filtros[] = array('mes',$request->mes);
                if(!empty($request->ano))
                $filtros[] = array('ano',$request->ano);

                $proyecto_meta = ProyectoMeta::where($filtros)->get();

                if(count($proyecto_meta)>0)
                {
    
                    if(!empty($request->id_proyecto))
                    $proyecto_meta[0]->id_proyecto = $request->id_proyecto;
                    if($request->cantidad!='')
                    $proyecto_meta[0]->cantidad = $request->cantidad;
                    if(!empty($request->mes))
                    $proyecto_meta[0]->mes = $request->mes;
                    if(!empty($request->ano))
                    $proyecto_meta[0]->ano = $request->ano;     
    
    
                    if($proyecto_meta[0]->save())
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
                    $proyecto_meta = new ProyectoMeta();

                    $proyecto_meta->id_proyecto = $request->id_proyecto;
                    $proyecto_meta->cantidad = $request->cantidad;
                    $proyecto_meta->mes = $request->mes;
                    $proyecto_meta->ano = $request->ano;            
                    $proyecto_meta->estado = $request->estado;
        
                    if($proyecto_meta->save())
                    {
                        $datos['estado'] = 1;
                        $datos['msg'] = 'Registros Creado';
                        $datos['request_data'] = $request->all();
                        $datos['id'] = $proyecto_meta->id;
                    }else{
                        $datos['estado'] = 0;
                        $datos['msg'] = 'Problemas al registrar';
                        $datos['request_data'] = $request->all();
                    }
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

            $proyecto_meta = ProyectoMeta::find($request->id);

            if(count($proyecto_meta)>0)
            {
                $proyecto_meta->estado = $request->estado;

                if($proyecto_meta->save())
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
