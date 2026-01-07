<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Unidad;
use App\UnidadAsignada;

class UnidadAsignadaController extends Controller
{
    public function asignarBroker(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR DATOS */
        if($request->unidades==null){
            $error['unidades'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        if($campos_requeridos==0){

            $id_brokers = $request->id_broker;

            foreach($id_brokers as $key => $value)
            {
                for($i=0;$i<count($request->unidades);$i++){
                    $filtros=[];
                    $filtros[] = array('id_unidad', $request->unidades[$i]);
                    $filtros[] = array('id_usuario', $value);
                    $filtros[] = array('estado', 1);
                    $cant_reg = UnidadAsignada::where($filtros)->count();
                    if($cant_reg==0){
                        $unidad_asignada = new UnidadAsignada();
                        $unidad_asignada->id_unidad = $request->unidades[$i];
                        $unidad_asignada->id_usuario = $value;
                        $unidad_asignada->estado = 1;
                        $unidad_asignada->save();
                    }
                }
            }
            
            $datos['estado'] = 1;
            $datos['msg'] = 'Registro Actualizado';
            $datos['request'] = $request->all();
        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos Requeridos';
            $datos['error'] = $error;
            $datos['request'] = $request->all();
        }
        return response($datos)->header('Content-Type', 'application/json');
    }

    public function eliminarAsignarBroker(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR DATOS */
        if($request->id_unidad==null){
            $error['id_unidad'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        if($request->id_usuario==null){
            $error['id_usuario'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        if($campos_requeridos==0){

            $unidad_asignada = UnidadAsignada::where('id_usuario',$request->id_usuario)
                                                ->where('id_unidad',$request->id_unidad)
                                                ->where('estado',1)
                                                ->first();

            if($unidad_asignada)
            {
            $unidad_asignada->estado =  0;
            $unidad_asignada->save();

            $datos['estado'] = 1;
            $datos['msg'] = 'Registro Actualizado';
            $datos['request'] = $request->all();
            }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Registro no actualizado';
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
    public function eliminarAsignarMasivo(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR DATOS */
        if($request->unidades==null){
            $error['id_unidad'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        if($campos_requeridos==0){

            $affected = UnidadAsignada::whereIn('id_unidad', $request->unidades)
                                        ->whereIn('id_usuario', $request->usuarios)
                                        ->update([
                                                'estado' => 0
                                                ]);

            if($affected){
                $datos['estado'] = 1;
                $datos['msg'] = 'Registro Actualizado';
                $datos['request'] = $request->all();
            }else{
                $datos['estado'] = 0;
                $datos['msg'] = 'Registro no actualizado';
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

    public function verAsignacionesDesasignacion(Request $request){
        $datos = array();
        $registros = array();
        $filtros = array();
        $campos_requeridos=0;
        if(empty($request->unidades)){
            $error['unidades'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        if($campos_requeridos==0){
            $registros = UnidadAsignada::where('estado', 1)
                                            ->whereIn('id_unidad', $request->unidades)
                                            ->with('usuario')
                                            ->groupBy('id_usuario')
                                            ->get();  

            $datos['registros'] = $registros;
            $datos['estado'] = 1;
            $datos['msg'] = 'Registro Actualizado';
            $datos['request'] = $request->all();
        }else{
            $datos['registros'] = $registros;
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos Requeridos';
            $datos['error'] = $error;
            $datos['request'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }
}
