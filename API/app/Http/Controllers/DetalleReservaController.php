<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use Illuminate\Routing\Controller;
use App\DetalleReserva;
use App\Reserva;
use App\Unidad;
use App\ReservaPromocion;

class DetalleReservaController extends Controller{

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
        
        $cant_reg = DetalleReserva::where($filtros)->count();

        if($cant_reg >0){
            $datos['estado'] = 1;
            $datos['cantidad_registros'] = $cant_reg;
            $datos['filtros'] = $filtros;
            $datos['request'] = $request->all();

            $registros = DetalleReserva::where($filtros)
                                                ->with('unidad')
                                                ->orderBy('precio_detalle_reserva','DESC')
                                                ->get();
                     
            $datos['registros'] = $registros;
        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Sin registros';
            $datos['request'] = $request->all();
            $datos['registros'] = array();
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

            $filtros[] = array('id_detalle_reserva', $request->id);
            $cant_reg = DetalleReserva::where($filtros)->count();

            if($cant_reg>0){
                $registro = DetalleReserva::find($request->id);
                //UNIDAD
                $registros = Unidad::find($registro->id_unidad);
                $registros->estado_texto = 'Disponible';
                $registros->estado_unidad = 1;
                $registros->bloqueo_sincro = 0;
                $registros->fecha_reserva = '0000-00-00';
                $registros->save();
                //FIN - UNIDAD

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
    public function modificar(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR CAMPOS */
        if(empty($request->id_reserva)||(int)$request->id_reserva==0){
            $error['id_reserva'] = 'Campo requerido';
            $campos_requeridos = 1;
        }
        /* FIN - VALIDACION CAMPOS */

        if($campos_requeridos==0){

            $datos['unidades']=$request->unidades;
            
            $exito=0;
            
            for($i=0;$i<count($request->unidades);$i++){
                
                if($request->unidades[$i]['id_detalle_reserva']>0){
                    $registros = DetalleReserva::find($request->unidades[$i]['id_detalle_reserva']);
                    $registros->delete();
                }
                
                $detalle = new DetalleReserva();
                $detalle->id_reserva = $request->id_reserva;
                $detalle->id_unidad = $request->unidades[$i]['id_unidad'];
                $detalle->nombre_unidad = $request->unidades[$i]['numero_unidad'];
                $detalle->tipo_unidad = $request->unidades[$i]['nombre_categoria_unidad'];
                $detalle->precio_detalle_reserva = $request->unidades[$i]['precio_unidad'];
                $detalle->descuento_detalle_reserva = $request->unidades[$i]['descuento'];
                if($detalle->save()){
                    $exito++;

                    $descuento_aplicado = $request->unidades[$i]['descuento'];
                    if(($request->unidades[$i]['nombre_categoria_unidad']=='Departamento')||($request->unidades[$i]['nombre_categoria_unidad']=='Local')){
                        
                        $reg_promo=ReservaPromocion::where('id_reserva', $request->id_reserva)->get();
                        if($reg_promo){
                            foreach ($reg_promo as $id_promo) {
                                $descuento_aplicado = $descuento_aplicado + $id_promo['porcentaje_dscto_promocion'];
                            }
                        }
                    }
                    $precio_venta = $request->unidades[$i]['precio_unidad'];
                    $precio_dscto = $precio_venta * ($descuento_aplicado/100);
                    $precio_venta = $precio_venta - $precio_dscto;
                    
                    //$prueba[] = $descuento_aplicado;

                    //UNIDAD
                    $registros = Unidad::find($request->unidades[$i]['id_unidad']);
                    $registros->estado_texto = 'Pre-Reservado Broker';
                    $registros->precio_uf = $precio_venta;
                    $registros->estado_unidad = 8;
                    $registros->bloqueo_sincro = 1;
                    $registros->fecha_reserva = date("Y-m-d");
                    $registros->save();
                    //FIN - UNIDAD
                    
                }
                
            }
            //$datos['prueba']=$prueba;

            if($exito==count($request->unidades)){
                $datos['estado'] = 1;
                $datos['msg'] = 'Registro modificado';
                $datos['request_data'] = $request->all();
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
    public function modificarPrecio(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR DATOS */
        if(empty($request->id_detalle_reserva)||(int)$request->id_detalle_reserva==0){
            $error['id_detalle_reserva'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        if($campos_requeridos==0){
            $filtros[] = array('id_detalle_reserva', $request->id_detalle_reserva);
            $cant_reg = DetalleReserva::where($filtros)->count();
            if($cant_reg>0){
                $unidad = DetalleReserva::find($request->id_detalle_reserva);
                $unidad->precio_detalle_reserva = $request->precio;
                if($unidad->save()){


                    $descuento_aplicado = $unidad->descuento;
                    if(($unidad->tipo_unidad=='Departamento')||($unidad->tipo_unidad=='Local')){
                        
                        $reg_promo=ReservaPromocion::where('id_reserva', $unidad->id_reserva)->get();
                        if($reg_promo){
                            foreach ($reg_promo as $id_promo) {
                                $descuento_aplicado = $descuento_aplicado + $id_promo['porcentaje_dscto_promocion'];
                            }
                        }
                    }
                    $precio_venta = $unidad->precio_detalle_reserva;
                    $precio_dscto = $precio_venta * ($descuento_aplicado/100);
                    $precio_venta = $precio_venta - $precio_dscto;
                    
                    //$prueba[] = $descuento_aplicado;

                    //UNIDAD
                    $registros = Unidad::find($unidad->id_unidad);
                    $registros->precio_uf = $precio_venta;
                    $registros->save();
                    //FIN - UNIDAD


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
