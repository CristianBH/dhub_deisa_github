<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use Illuminate\Routing\Controller;
use App\Broker;
use App\Unidad;
use App\UnidadAsignada;
use App\DetalleReserva;
use App\Reserva;
use App\TipoUsuario;

class BrokerController extends Controller{
    public function ingresar(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        $registro = new Broker();

        /* VALIDACION CAMPOS */
        if(empty($request->nombre)){
            $error['nombre'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        if(empty($request->apellido)){
            $error['apellido'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        if(empty($request->email)){
            $error['email'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        if(empty($request->usuario)){
            $error['usuario'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        if(empty($request->password)){
            $error['password'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        /* FIN - VALIDACION CAMPOS */

        if($campos_requeridos==0){

            $filtros_veri[] = array('usuario',$request->usuario);
            $cant_reg = Broker::where($filtros_veri)->count();
            if($cant_reg==0){
                $registro->nombre = $request->nombre;
                $registro->apellido_paterno = $request->apellido;
                $registro->email = $request->email;
                $registro->rut = $request->rut;
                $registro->telefono = $request->telefono;
                $registro->usuario = $request->usuario;
                $registro->password = encrypt($request->password);
                if(!empty($request->tipo_usuario)){
                    $registro->id_tipo_usuario = $request->tipo_usuario;
                }else{
                    $registro->id_tipo_usuario = 3;
                }
                $registro->estado = 1;
    
                if($registro->save()){
                    $datos['estado'] = 1;
                    $datos['msg'] = 'Registro Creado';
                    $datos['request_data'] = $request->all();
                    $datos['id'] = $registro->id;
                }else{
                    $datos['estado'] = 0;
                    $datos['msg'] = 'Problemas al registrar';
                    $datos['request_data'] = $request->all();
                }
            }else{
                $datos['estado'] = 2;
                $datos['msg'] = 'Nombre de usuario ya registrado';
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
            $filtros[] = array('id', $request->id);
        }
        if(!empty($request->id_tipo_usuario)){
            $filtros[] = array('id_tipo_usuario', $request->id_tipo_usuario);
        }
        if(!empty($request->estado)){
            $filtros[] = array('estado', $request->estado);
        }
        if(count($filtros)==0){
            $cant_reg = Broker::count();
        }else{
            $cant_reg = Broker::where($filtros)->count();
        }

        if($cant_reg >0){
            $datos['estado'] = 1;
            $datos['cantidad_registros'] = $cant_reg;
            $datos['filtros'] = $filtros;
            $datos['request'] = $request->all();

            if(count($filtros)==0){
                $registros = Broker::with('tipo_usuario')->get();
            }else{
                $registros = Broker::where($filtros)->with('tipo_usuario')->get();
            }
                     
            $datos['registros'] = $registros;
        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Sin registros';
            $datos['request'] = $request->all();
            $datos['registros'] = array();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }

    public function modificar(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR CAMPOS */
        if(empty($request->id)||(int)$request->id==0){
            $error['id'] = 'Campo requerido';
            $campos_requeridos = 1;
        }
        if(empty($request->nombre)){
            $error['nombre'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        if(empty($request->apellido)){
            $error['apellido'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        if(empty($request->email)){
            $error['email'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        /* FIN - VALIDACION CAMPOS */

        if($campos_requeridos==0){

            $registro = Broker::find($request->id);

            $filtros[] = array('id',$request->id);
            $cant_reg = Broker::where($filtros)->count();
            if($cant_reg > 0){
                $registro->nombre = $request->nombre;
                $registro->apellido_paterno = $request->apellido;
                $registro->email = $request->email;
                $registro->rut = $request->rut;
                $registro->telefono = $request->telefono;
                if(!empty($request->tipo_usuario)){
                    $registro->id_tipo_usuario = $request->tipo_usuario;
                }
                
                if($registro->save()){
                    $datos['estado'] = 1;
                    $datos['msg'] = 'Registro modificado';
                    $datos['request_data'] = $request->all();
                }else{
                    $datos['estado'] = 0;
                    $datos['msg'] = 'Problemas al modificar';
                    $datos['request_data'] = $request->all();
                }
            }else{
                $datos['estado'] = 0;
                $datos['msg'] = 'Registro no existente, vuelva a intentarlo.';
                $datos['request_data'] = $request->all();
            }
        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos obligatorios requeridos.';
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

            // $registro = Broker::find($request->id);
            $filtros[] = array('id', $request->id);
            $cant_reg = Broker::where($filtros)->count();

            if($cant_reg>0){
                $registro = Broker::find($request->id);
                $registro->estado = $request->estado;

                if($registro->save()){
                    $datos['estado'] = 1;
                    $datos['msg'] = 'Registro actualizado';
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
            $datos['msg'] = 'Campos requeridos';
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

            $filtros[] = array('id', $request->id);
            $cant_reg = Broker::where($filtros)->count();
            if($cant_reg>0){
                $registro = Broker::find($request->id);
                $registro->delete();

                $result_asig=UnidadAsignada::where('id_usuario',$request->id)->delete(); 
                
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

    public function modificar_pass(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR CAMPOS */
        if(empty($request->id)||(int)$request->id==0){
            $error['id'] = 'Campo requerido';
            $campos_requeridos = 1;
        }
        if(empty($request->password)){
            $error['password'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        /* FIN - VALIDACION CAMPOS */

        if($campos_requeridos==0){

            $registro = Broker::find($request->id);

            if(count($registro)){
                $registro->password = encrypt($request->password);
                
                if($registro->save()){
                    $datos['estado'] = 1;
                    $datos['msg'] = 'Registro modificado';
                    $datos['request_data'] = $request->all();
                }else{
                    $datos['estado'] = 0;
                    $datos['msg'] = 'Problemas al modificar';
                    $datos['request_data'] = $request->all();
                }
            }else{
                $datos['estado'] = 0;
                $datos['msg'] = 'Registro no existente, vuelva a intentarlo.';
                $datos['request_data'] = $request->all();
            }
        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos obligatorios requeridos.';
            $datos['error'] = $error;
            $datos['request_data'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }

    public function verBrokerAsignacion(Request $request){
        $datos = array();
        $filtros = array();

        $filtros[] = array('estado', 1);
        $filtros[] = array('id_tipo_usuario', 3);
        $cant_reg = Broker::where($filtros)->count();

        if($cant_reg >0){
            
            $registros = Broker::where($filtros)->get();
            foreach($registros as $key2 => $value2){
                $value2->unidades_asignadas=[];
                $fil=array();
                $fil[] = array('id_usuario', $value2->id);
                

                $detalle_reservas_broker = array();
                $reservas_atendidas = Reserva::where($fil)->with('detalleReserva')->get();
                foreach($reservas_atendidas as $key => $value){
                    $fil2 = array();
                    $fil2[] = array('id_reserva', $value->id_reserva);

                    $existe = DetalleReserva::where($fil2)->count();
                    if($existe>0){
                        $detalle_reserva = DetalleReserva::where($fil2)->with('unidad')->get();
                        foreach($detalle_reserva as $key3 => $value3){
                            $detalle_reservas_broker[] = $detalle_reserva[$key3];
                        }
                        
                    }
                    
                }

                $value2->detalle_reservas_atendidas = $detalle_reservas_broker;

                $unidades_asignadas = UnidadAsignada::where($fil)->with('unidad')->get();
                foreach($unidades_asignadas as $key => $value){
                    $fil2 = array();
                    $fil2[] = array('id_unidad', $value->id_unidad);
                    $existe = DetalleReserva::where($fil2)->count();
                    if($existe>0){
                        $value2->unidades_asignadas = $unidades_asignadas;
                    }
                }   
            }
                     
            $datos['registros'] = $registros;
            $datos['estado'] = 1;
            $datos['cantidad_registros'] = $cant_reg;
            $datos['filtros'] = $filtros;
            $datos['request'] = $request->all();
        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Sin registros';
            $datos['request'] = $request->all();
            $datos['registros'] = array();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }
}
