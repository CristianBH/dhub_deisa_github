<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use Illuminate\Routing\Controller;
use App\Reserva;
use App\DetalleReserva;
use App\Unidad;
use App\UnidadAsignada;
use App\ReservaDocumento;
use App\ReservaPromocion;

class ReservaController extends Controller{

    public function verRegistros(Request $request){
        $datos = array();
        $filtros = array();

        /* VALIDACION CAMPOS */
        // if(empty($request->id)||(int)$request->id==0){
        //     $error['id'] = 'campo requerido';
        //     $campos_requeridos = 1;
        // }
        /* CAMPOS FILTRO */
        
        if(!empty($request->id)){
            $filtros[] = array('id_reserva', $request->id);
        }
        if(!empty($request->estado)){
            $filtros[] = array('estado', $request->estado);
        }
        if(!empty($request->id_proyecto)){
            $filtros[] = array('id_proyecto', $request->id_proyecto);
        }
        if(!empty($request->buscar)){
            $filtros[] = array('email_reserva','like','%'.$request->buscar.'%');
        }
        if(!empty($request->buscar)){
            $filtros[] = array('rut_reserva','like','%'.$request->buscar.'%');
        }
        if(!empty($request->id_usuario)){
            $filtros[] = array('id_usuario', $request->id_usuario);
        }
        
        if(count($filtros)==0){
            $cant_reg = Reserva::count();
        }else{
            $cant_reg = Reserva::where($filtros)->count();
        }

        if($cant_reg >0){
            if(count($filtros)==0){
                $registros = Reserva::with('usuario')
                                        ->with('proyecto')
                                        ->with('detalleReserva')
                                        ->with('reservaPromocion')
                                        ->get();
            }else{
                $registros = Reserva::where($filtros)
                                            ->with('usuario')
                                            ->with('proyecto')
                                            ->with('detalleReserva')
                                            ->with('reservaPromocion')
                                            ->get();
            }

            $datos['estado'] = 1;
            $datos['cantidad_registros'] = $cant_reg;
            $datos['filtros'] = $filtros;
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

    public function ingresar(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        $registro = new Reserva();

        /* VALIDACION CAMPOS */
        if(empty($request->id_usuario)){
            $error['id_usuario'] = 'campo requerido';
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
        if(empty($request->rut)){
            $error['rut'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        if(empty($request->email)){
            $error['email'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        /* FIN - VALIDACION CAMPOS */

        if($campos_requeridos==0){
            $filtros[] = array('id', $request->id_unidad);
            $reg_num = Unidad::where($filtros)->count();

            if($reg_num>0){
                $registros = Unidad::with('proyecto')
                                    ->with('estado_unidad')
                                    ->find($request->id_unidad);

                // Validar si la unidad ya está reservada
                $reservada = DetalleReserva::where('id_unidad', $request->id_unidad)->count();
                if($reservada > 0){
                    $datos['estado'] = 2;
                    $datos['msg'] = 'La unidad ya se encuentra reservada';
                    $datos['request_data'] = $request->all();
                    return response($datos)->header('Content-Type', 'application/json');
                }

                $registro->id_usuario = $request->id_usuario;
                $registro->nombre_reserva = $request->nombre;
                $registro->apellido_reserva = $request->apellido;
                $registro->rut_reserva = $request->rut;
                $registro->email_reserva = $request->email;
                $registro->telefono_reserva = $request->telefono;
                $registro->uf_reserva = $request->valor_uf;
                $registro->id_proyecto = $registros->proyecto->id;
                $registro->nombre_proyecto = $registros->proyecto->nombre;

                if($request->estado==1){
                    $registro->estado = 1;
                }

                if($registro->save()){
                    $datos['estado'] = 1;
                    $datos['msg'] = 'Registro Creado';
                    $datos['request_data'] = $request->all();
                    $datos['id'] = $registro->id_reserva;
                    $datos['registros'] = $registros;

                    //UNIDAD
                    $registros->estado_texto = 'Pre-Reservado Broker';
                    $registros->precio_uf = $registros['precio_broker'];
                    $registros->estado_unidad = 8;
                    $registros->bloqueo_sincro = 1;
                    $registros->fecha_reserva = date("Y-m-d");
                    $registros->save();
                    //FIN - UNIDAD


                    $detalle = new DetalleReserva();
                    $detalle->id_reserva = $registro->id_reserva;
                    $detalle->id_unidad = $request->id_unidad;
                    $detalle->nombre_unidad = $registros['numeto_depto'];
                    $detalle->tipo_unidad = $registros['tipo'];
                    $detalle->precio_detalle_reserva = $registros['precio_broker'];
                    $detalle->descuento_detalle_reserva = 0;
                    $detalle->save();

                }else{
                    $datos['estado'] = 0;
                    $datos['msg'] = 'Problemas al registrar';
                    $datos['request_data'] = $request->all();
                }
                
            }else{
                $datos['estado'] = 0;
                $datos['msg'] = 'Unidad no encontrada';
                $datos['request'] = $request->all();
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

        /* VALIDAR CAMPOS */
        if(empty($request->id)||(int)$request->id==0){
            $error['id'] = 'Campo requerido';
            $campos_requeridos = 1;
        }
        /* FIN - VALIDACION CAMPOS */

        if($campos_requeridos==0){

            $filtros[] = array('id_reserva', $request->id);
            $cant_reg = Reserva::where($filtros)->count();

            if($cant_reg>0){
                $registro = Reserva::find($request->id);
                if(!empty($request->promo_reserva))
                    $registro->promo_reserva = $request->promo_reserva;
                if(!empty($request->cuotas_pie))
                    $registro->cuotas_pie = $request->cuotas_pie;
                if(!empty($request->porcentaje_pie_reserva))
                    $registro->porcentaje_pie_reserva = $request->porcentaje_pie_reserva;
                if(!empty($request->cuotas_reserva))
                    $registro->cuotas_reserva = $request->cuotas_reserva;

                if(!empty($request->nacionalidad_reserva))    
                    $registro->nacionalidad_reserva = $request->nacionalidad_reserva;
                if(!empty($request->profesion_reserva))    
                    $registro->profesion_reserva = $request->profesion_reserva;
                if(!empty($request->estadocivil_reserva))    
                    $registro->estadocivil_reserva = $request->estadocivil_reserva;
                if(!empty($request->domicilio_reserva))    
                    $registro->domicilio_reserva = $request->domicilio_reserva;
                if(!empty($request->regmatrimonial_reserva))    
                    $registro->regmatrimonial_reserva = $request->regmatrimonial_reserva;
                if(!empty($request->nombreconyuge_reserva))    
                    $registro->nombreconyuge_reserva = $request->nombreconyuge_reserva;
                if(!empty($request->rutconyuge_reserva))    
                    $registro->rutconyuge_reserva = $request->rutconyuge_reserva;
                if(!empty($request->telefonocasa_reserva))    
                    $registro->telefonocasa_reserva = $request->telefonocasa_reserva;
                if(!empty($request->telefonooficina_reserva))    
                    $registro->telefonooficina_reserva = $request->telefonooficina_reserva;
                if(!empty($request->telefonocelular_reserva))    
                    $registro->telefonocelular_reserva = $request->telefonocelular_reserva;
                if(!empty($request->tipocompra_reserva))    
                    $registro->tipocompra_reserva = $request->tipocompra_reserva;
                if(!empty($request->banco_reserva))    
                    $registro->banco_reserva = $request->banco_reserva;
                if(!empty($request->politicamente_reserva))    
                    $registro->politicamente_reserva = $request->politicamente_reserva;
                if(!empty($request->fecha_promesa_reserva))    
                    $registro->fecha_promesa_reserva = $request->fecha_promesa_reserva;
                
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

    public function anular(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDACION CAMPOS */
        if(empty($request->id_reserva)){
            $error['id_usuario'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        /* FIN - VALIDACION CAMPOS */

        if($campos_requeridos==0){
            

            $filtros = array();
            $filtros[] = array('id_reserva', $request->id_reserva);
            $registros = DetalleReserva::where($filtros)->get();

            foreach($registros as $key => $value){
                $d_uni = Unidad::find($value->id_unidad);
                $d_uni->estado_texto = 'Disponible';
                $d_uni->precio_uf = $d_uni->precio_minimo_inmobiliaria;
                $d_uni->estado_unidad = 1;
                $d_uni->bloqueo_sincro = 0;
                $d_uni->fecha_reserva = '0000-00-00';
                $d_uni->save();

                $d_res = DetalleReserva::find($value->id_detalle_reserva);
                $d_res->delete();
            }   
            
            $filtros2 = array();
            $filtros2[] = array('id_reserva', $request->id_reserva);
            $res_doc = ReservaDocumento::where($filtros2)->get();
            foreach($res_doc as $key => $value2){
                $rd_uni = ReservaDocumento::find($value2->id_reserva_documento);
                $rd_uni->delete();
            }
            
            
            $res = Reserva::where($filtros)->find($request->id_reserva);
            $res->delete();

            $datos['estado'] = 1;
            $datos['msg'] = 'Registro Anulado';
            $datos['request_data'] = $request->all();
        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos requeridos';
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

            $filtros[] = array('id_reserva', $request->id);
            $cant_reg = Reserva::where($filtros)->count();

            if($cant_reg>0){
                $registro = Reserva::find($request->id);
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

    public function estadoAdmin(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR DATOS */
        if(empty($request->id)||(int)$request->id==0){
            $error['id'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        if($campos_requeridos==0){

            $filtros[] = array('id_reserva', $request->id);
            $cant_reg = Reserva::where($filtros)->count();

            if($cant_reg>0){
                $registro = Reserva::find($request->id);
                $registro->estado_preaprobado = $request->estado;
                switch($request->estado){
                    case 0:
                        $registro->estado = 1;
                        $registro->fecha_promesa_reserva = '';
                    break;
                    case 1:
                        $registro->estado = 1;
                        $registro->fecha_promesa_reserva = '';
                    break;
                    case 3:
                        $registro->estado = 1;
                        $registro->fecha_promesa_reserva = $request->fecha_promesa;
                    break;                    
                }

                if($registro->save()){

                    $filtros = array();
                    $filtros[] = array('id_reserva', $request->id);
                    $registros = DetalleReserva::where($filtros)->get();
                    foreach($registros as $key => $value){
                        $d_uni = Unidad::find($value->id_unidad);
                        switch($request->estado){
                            case 0:
                                $d_uni->estado_texto = 'Pre-Reservado Broker';
                                $d_uni->estado_unidad = 8;
                            break;
                            case 1:
                                $d_uni->estado_texto = 'Reserva Aprobada';
                                $d_uni->estado_unidad = 6;
                            break;
                            case 3:
                                $d_uni->estado_texto = 'Promesado';
                                $d_uni->estado_unidad = 3;
                                $d_uni->fecha_promesa = $request->fecha_promesa;
                            break;
                        }
                        $d_uni->save();
                    }   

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

    public function rechazar(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR DATOS */
        if(empty($request->id)||(int)$request->id==0){
            $error['id'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        if($campos_requeridos==0){

            $filtros[] = array('id_reserva', $request->id);
            $cant_reg = Reserva::where($filtros)->count();

            if($cant_reg>0){
                $registro = Reserva::find($request->id);
                $registro->estado = 2;
                $registro->estado_preaprobado = 0;
                $registro->comentario = $request->comentario;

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
    
    public function dscto24d(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR DATOS */
        if(empty($request->id)||(int)$request->id==0){
            $error['id'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        if($campos_requeridos==0){

            $filtros[] = array('id_reserva', $request->id);
            $cant_reg = Reserva::where($filtros)->count();

            if($cant_reg>0){
                $registro = Reserva::find($request->id);
                $registro->dscto24d_reserva = $request->estado;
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

    public function arriendo(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR DATOS */
        if(empty($request->id)||(int)$request->id==0){
            $error['id'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        if($campos_requeridos==0){
            $filtros[] = array('id_reserva', $request->id);
            $cant_reg = Reserva::where($filtros)->count();
            
            if($cant_reg>0){
                $registro = Reserva::find($request->id);
                $registro->arriendo_asegurado_reserva = $request->estado;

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

    public function reasignar(Request $request){

        $datos = array();
        $filtros = array();

        $filtros[] = array('id_reserva', $request->id_reserva);

        $estado = Reserva::where($filtros)->count();
        if($estado>0){
            $registro = Reserva::where($filtros)->update([
             'id_usuario' => $request->id_usuario
            ]);

            $cant_detalle_res = DetalleReserva::where($filtros)->count();

            if($cant_detalle_res>0){
                $detalle_res = DetalleReserva::where($filtros)->get();
                foreach ($detalle_res as $key => $value){
                    $filtro2 = array();
                    $filtro2[] = array('id_unidad', $value->id_unidad);
                    $filtro2[] = array('id_usuario', $request->id_usuario);
                    
                    $cant_registro_unidad = UnidadAsignada::where($filtro2)->count();
                    if($cant_registro_unidad==0){
                        $nueva_asig = new UnidadAsignada();
                        $nueva_asig->id_usuario = $request->id_usuario;
                        $nueva_asig->id_unidad = $value->id_unidad;
                        $nueva_asig->estado = 1;
                        $nueva_asig->save();
                    }
                }

            }


            $datos['estado'] = 1;
            $datos['msg'] = 'Contraseña cambiada';
        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Token caducado';

        }
        return response($datos)->header('Content-type','application/json');
    }

    public function ingresarPromocion(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        $registro = new Reserva();

        /* VALIDACION CAMPOS */
        if(empty($request->id)){
            $error['id_reserva'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        /* FIN - VALIDACION CAMPOS */

        if($campos_requeridos==0){

            ReservaPromocion::where('id_reserva', $request->id)->delete();

            if($request->promociones){
                foreach ($request->promociones as $id_promo) {
                    $reg = new ReservaPromocion();
                    $reg->id_reserva = $request->id;
                    $reg->id_promocion = $id_promo['id'];
                    $reg->nombre_promocion = $id_promo['nombre'];
                    $reg->porcentaje_dscto_promocion = $id_promo['descuento'];
                    $reg->estado = 1;
                    $reg->save();
                }
            }

            $datos['estado'] = 1;
            $datos['msg'] = 'Guardado';
            $datos['request_data'] = $request->all();
        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos requeridos';
            $datos['error'] = $error;
            $datos['request_data'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }
}
