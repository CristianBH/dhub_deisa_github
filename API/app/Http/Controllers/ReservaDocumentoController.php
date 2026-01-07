<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use Illuminate\Routing\Controller;
use App\ReservaDocumento;

class ReservaDocumentoController extends Controller{

    public function verRegistros(Request $request){
        $datos = array();
        $filtros = array();

        /* VALIDACION CAMPOS */
        if(empty($request->id)||(int)$request->id==0){
            $error['id'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        /* CAMPOS FILTRO */
        
        if(!empty($request->id)){
            $filtros[] = array('id_reserva', $request->id);
        }

        
        $cant_reg = ReservaDocumento::where($filtros)->count();

        if($cant_reg >0){
            $datos['estado'] = 1;
            $datos['cantidad_registros'] = $cant_reg;
            $datos['filtros'] = $filtros;
            $datos['request'] = $request->all();

            $registros = ReservaDocumento::where($filtros)->get();
                     
            $datos['registros'] = $registros;
        }else{
            $datos['estado'] = 1;
            $datos['msg'] = 'Sin registros';
            $datos['cantidad_registros'] = 0;
            $datos['request'] = $request->all();
            $datos['registros'] = array();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }

    public function ingresar(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        

        /* VALIDACION CAMPOS */
        if(empty($request->id_reserva)){
            $error['id_reserva'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        /* FIN - VALIDACION CAMPOS */

        if($campos_requeridos==0){
            $conteo=0;
            for($i=0;$i<count($request->documentos);$i++){
                $registro = new ReservaDocumento();
                $registro->id_reserva = $request->id_reserva;
                $registro->nombre_reserva_documento = $request->documentos[$i]['nombre'];
                $registro->documento_reserva_documento = $request->documentos[$i]['url'];
                $registro->estado = 0;
                if($registro->save()){
                    $conteo++;
                }
            }
            

            if($conteo==count($request->documentos)){
                $datos['estado'] = 1;
                $datos['msg'] = 'Registro Creado';
                $datos['request_data'] = $request->all();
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

            $filtros[] = array('id_reserva_documento', $request->id);
            $cant_reg = ReservaDocumento::where($filtros)->count();
            if($cant_reg>0){
                $registro = ReservaDocumento::find($request->id);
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

    
}
