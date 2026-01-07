<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use Illuminate\Routing\Controller;
use App\CondicionComercial;
use App\Proyecto;
use App\UnidadAsignada;

class CondicionComercialController extends Controller
{
    public function verRegistros(Request $request){
        $datos = array();
        $filtros = array();

        $query = CondicionComercial::with('proyecto');

        if(!empty($request->id_usuario)){
            $query->whereIn('id_proyecto', $proyectos_ids);
        }

        if(!empty($request->id_proyecto)){
            $query->where('id_proyecto', $request->id_proyecto);
        }

        $cant_reg = $query->count();

        if($cant_reg > 0){
            $registros = $query->orderBy('id_condicion_comercial', 'ASC')->get();
            $datos['estado'] = 1;
            $datos['cantidad_registros'] = $cant_reg;
            $datos['request'] = $request->all();
            $datos['registros'] = $registros;

        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Sin registros';
            $datos['request'] = $request->all();
            $datos['registros'] = array();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }
    public function verRegistro(Request $request){

        $datos = array();
        $filtros = array();
        $error = array();
        $campos_requeridos = 0;


        /* VALIDACION CAMPOS */
        if(empty($request->id)||(int)$request->id==0){
            $error['id'] = 'campo requerido';
            $campos_requeridos = 1;
        }


        /* CAMPOS FILTRO */
        if(!empty($request->id))
            $filtros[] = array('id_condicion_comercial',$request->id);


        if($campos_requeridos==0){

            $cant_reg = CondicionComercial::where($filtros)->count();

            if($cant_reg > 0){
                $registros = CondicionComercial::where($filtros)->with('proyecto')->find($request->id);
                $datos['estado'] = 1;
                $datos['registros'] = $registros;
                $datos['request'] = $request->all();
            }else{
                $datos['estado'] = 0;
                $datos['msg'] = 'Sin registros';
                $datos['request'] = $request->all();
                $datos['registros'] = array();
            }
        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos Requeridos';
            $datos['request'] = $request->all();
            $datos['error'] = $error;
        }

        return response($datos)->header('Content-Type', 'application/json');

    }
    public function ingresar(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDACION CAMPOS */
        $id_proyectos = json_decode($request->id_proyecto, true);
        if(!is_array($id_proyectos) || empty($id_proyectos)){
            $error['id_proyecto'] = 'campo requerido y debe ser un array';
            $campos_requeridos = 1;
        }
        if(empty($request->nombre_condicion_comercial)||trim($request->nombre_condicion_comercial)==''){
            $error['nombre_condicion_comercial'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        /* FIN - VALIDACION CAMPOS */

        if($campos_requeridos==0){
            $documento_path = null;
            if($request->hasFile('documento_condicion_comercial')){
                $file = $request->file('documento_condicion_comercial');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = dirname(__DIR__, 4) . '/documentos_condicion_comercial';
                if(!file_exists($path)){
                    mkdir($path, 0755, true);
                }
                $file->move($path, $filename);
                $documento_path = 'documentos_condicion_comercial/' . $filename;
            }

            $ids_creados = array();
            $errores = array();
            foreach($id_proyectos as $id_proyecto){
                $condicion_comercial = new CondicionComercial();
                $condicion_comercial->id_proyecto = $id_proyecto;
                $condicion_comercial->nombre_condicion_comercial = $request->nombre_condicion_comercial;
                $condicion_comercial->estado = $request->estado ?? 1;
                $condicion_comercial->documento_condicion_comercial = $documento_path;

                if($condicion_comercial->save()){
                    $ids_creados[] = $condicion_comercial->id_condicion_comercial;
                }else{
                    $errores[] = 'Problemas al registrar para id_proyecto: ' . $id_proyecto;
                }
            }

            if(count($errores) == 0){
                $datos['estado'] = 1;
                $datos['msg'] = 'Registros Creados';
                $datos['request_data'] = $request->all();
                $datos['ids'] = $ids_creados;
            }else{
                $datos['estado'] = 0;
                $datos['msg'] = 'Problemas al registrar algunos registros';
                $datos['errores'] = $errores;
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

        if($campos_requeridos==0){
            $condicion_comercial = CondicionComercial::find($request->id);

            if($condicion_comercial){

                $condicion_comercial->id_proyecto = $request->id_proyecto;
                $condicion_comercial->nombre_condicion_comercial = $request->nombre_condicion_comercial;
                $condicion_comercial->estado = $request->estado ?? 1;

                if($request->hasFile('documento_condicion_comercial')){
                    $file = $request->file('documento_condicion_comercial');
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $path = dirname(__DIR__, 4) . '/documentos_condicion_comercial';
                    if(!file_exists($path)){
                        mkdir($path, 0755, true);
                    }
                    $file->move($path, $filename);
                    $condicion_comercial->documento_condicion_comercial = 'documentos_condicion_comercial/' . $filename;
                }

                if($condicion_comercial->save()){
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

        if($campos_requeridos==0){

            $registro = CondicionComercial::find($request->id);

            if($registro){
                $registro->estado = $request->estado;

                if($registro->save()){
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
    public function eliminar(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR DATOS */
        if(empty($request->id)||(int)$request->id==0){
            $error['id'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        if($campos_requeridos==0){

            $filtros[] = array('id_condicion_comercial', $request->id);
            $cant_reg = CondicionComercial::where($filtros)->count();
            if($cant_reg>0){
                $registro = CondicionComercial::find($request->id);
                $registro->delete();

                $datos['estado'] = 1;
                $datos['msg'] = 'Registro eliminado';
                $datos['request'] = $request->all();
            }else{
                $datos['estado'] = 0;
                $datos['msg'] = 'Registro no existe';
                $datos['request'] = $request->all();
            }
        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos requeridos';
            $datos['error'] = $error;
            $datos['request'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }
    public function verRegistrosBroker(Request $request){
        $datos = array();

        $proyectos_ids = [];

        // Obtener proyectos de las unidades asignadas al usuario
        if(!empty($request->id_usuario)){
            $registros_asignadas = UnidadAsignada::where('estado', 1)
                                                ->whereIn('id_usuario', [$request->id_usuario])
                                                ->with('unidad')
                                                ->get();

            foreach($registros_asignadas as $asignada){
                if($asignada->unidad && !in_array($asignada->unidad->id_proyecto, $proyectos_ids)){
                    $proyectos_ids[] = $asignada->unidad->id_proyecto;
                }
            }

            // Incluir siempre condiciones con id_proyecto = 0
            $proyectos_ids[] = 0;
        }

        $query = CondicionComercial::where('estado', 1)->with('proyecto');

        if(!empty($request->id_usuario)){
            $query->whereIn('id_proyecto', $proyectos_ids);
        }

        $cant_reg = $query->count();

        if($cant_reg > 0){
            $registros = $query->orderBy('id_condicion_comercial', 'ASC')->get();
            $datos['estado'] = 1;
            $datos['cantidad_registros'] = $cant_reg;
            $datos['proyectos_ids'] = $proyectos_ids;
            $datos['request'] = $request->all();
            $datos['registros'] = $registros;

        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Sin registros';
            $datos['request'] = $request->all();
            $datos['registros'] = array();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }
}