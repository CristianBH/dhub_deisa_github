<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use Illuminate\Routing\Controller;
use App\Promocion;
use App\Proyecto;
use App\Reserva;
use App\DetalleReserva;
use App\Unidad;
use App\ReservaPromocion; // Agregado para acceder al modelo ReservaPromocion

class PromocionController extends Controller{
    public function verRegistros(Request $request){
        $datos = array();
        $filtros = array();
        $filtros2 = array();

        if(!empty($request->id)){
            $filtros[] = array('id_promocion',$request->id);
        }
        if(!empty($request->nombre)){
            $filtros[] = array('nombre_promocion','like','%'.$request->nombre.'%');
        }
        if($request->estado!=''){
            $filtros[] = array('estado',$request->estado);
        }
        if(!empty($request->id_proyecto)){
            $filtros2[] = $request->id_proyecto;
            $filtros2[] = 0;
        }

        if(count($filtros)>0){
            $cant_reg = Promocion::where($filtros)->count();
        }else{
            $cant_reg = Promocion::count();
        }
        

        if($cant_reg >0){
            if(count($filtros)>0){
                if(count($filtros2)>0){
                    $registros = Promocion::where($filtros)->whereIn('id_proyecto',$filtros2)->with('proyecto')->get();
                }else{
                    $registros = Promocion::where($filtros)->with('proyecto')->get();
                }
            }else{
                if(count($filtros2)>0){
                    $registros = Promocion::whereIn('id_proyecto',$filtros2)->with('proyecto')->get();
                }else{
                    $registros = Promocion::with('proyecto')->get();
                }
            }
            
            $datos['estado'] = 1;
            $datos['cantidad_registros'] = $cant_reg;
            //$datos['filtros'] = $filtros;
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
            $filtros[] = array('id_promocion',$request->id);
        if(!empty($request->nombre))
            $filtros[] = array('nombre_promocion','like','%'.$request->nombre.'%');
        if($request->estado!='')
            $filtros[] = array('estado',$request->estado);


        if($campos_requeridos==0){

            $cant_reg = Promocion::where($filtros)->count();

            if($cant_reg >0){
                // Generamos la consulta
                $registros = Promocion::where($filtros)->find($request->id);

                if($registros->count()){
                    $datos['estado'] = 1;
                    $datos['registros'] = $registros;
                    $datos['request'] = $request->all();

                }else{
                    $datos['estado'] = 0;
                    $datos['msg'] = 'Registro no encontrado';
                    $datos['request'] = $request->all();
                    $datos['registros'] = array();
                }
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
            $datos['registros'] = array();
        }

        return response($datos)->header('Content-Type', 'application/json');

    }

    public function ingresar(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDACION CAMPOS */
        if(empty($request->nombre)||trim($request->nombre)==''){
            $error['nombre'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        if(!is_array($request->id_proyecto) || empty($request->id_proyecto)){
            $error['id_proyecto'] = 'campo requerido y debe ser un array';
            $campos_requeridos = 1;
        }

        /* FIN - VALIDACION CAMPOS */

        if($campos_requeridos==0){
            $ids_creados = array();
            $errores = array();
            foreach($request->id_proyecto as $id_proyecto){
                $promocion = new Promocion();
                $promocion->nombre_promocion = $request->nombre;
                $promocion->porcentaje_dscto_promocion = $request->descuento;
                $promocion->id_proyecto = $id_proyecto;
                $promocion->modo_dscto_promocion = $request->modo;

                if($promocion->save()){
                    $ids_creados[] = $promocion->id_promocion;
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

        if(empty($request->nombre)||trim($request->nombre)==''){
            $error['nombre'] = 'Campo requerido';
            $campos_requeridos = 1;
        }


        if($campos_requeridos==0){
            $promocion = Promocion::find($request->id);
            
            if($promocion){
                if(!empty($request->nombre))
                    $promocion->nombre_promocion = $request->nombre;
                if(!empty($request->descuento))
                    $promocion->porcentaje_dscto_promocion = $request->descuento;
                if(!empty($request->id_proyecto))
                    $promocion->id_proyecto = $request->id_proyecto;
                if(!empty($request->modo))
                    $promocion->modo_dscto_promocion = $request->modo;


                if($promocion->save()){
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

            $promocion = Promocion::find($request->id);

            if($promocion){
                $promocion->estado = $request->estado;

                if($promocion->save()){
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

            $filtros[] = array('id_promocion', $request->id);
            $cant_reg = Promocion::where($filtros)->count();
            if($cant_reg>0){
                $registro = Promocion::find($request->id);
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

    public function costosPorMes(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;
        $costosPorPromocion = []; // Array para almacenar los costos por promoción

        /* VALIDACION CAMPOS */
        if(empty($request->mes)||(int)$request->mes==0){
            $error['mes'] = 'Campo requerido';
            $campos_requeridos = 1;
        }
        if(empty($request->ano)||(int)$request->ano==0){
            $error['ano'] = 'Campo requerido';
            $campos_requeridos = 1;
        }
        if(empty($request->id_proyecto) || (!is_array($request->id_proyecto) && (int)$request->id_proyecto==0)){
            $error['id_proyecto'] = 'Campo requerido y debe ser un array o un entero válido';
            $campos_requeridos = 1;
        }

        if($campos_requeridos == 0){
            $idProyectos = is_array($request->id_proyecto) ? $request->id_proyecto : [(int)$request->id_proyecto];

            $reservas = Reserva::whereIn('id_proyecto', $idProyectos)
                                        ->whereYear('fecha_registro', '=', (int) $request->ano)
                                        ->whereMonth('fecha_registro', '=', (int) $request->mes)
                                        ->with('usuario')
                                        ->with('proyecto')
                                        ->with('detalleReserva')
                                        ->with('reservaPromocion')
                                        ->get();


            foreach ($reservas as $reserva) {
                 foreach ($reserva->reservaPromocion as $reservaPromocion) {
                    $promocion = Promocion::find($reservaPromocion->id_promocion);
                    if ($promocion) {
                        $costoPromocionActual = 0;
                        $promocionId = $promocion->id_promocion;
                        $promocionNombre = $promocion->nombre_promocion;

                        if (!isset($costosPorPromocion[$promocionId])) {
                            $costosPorPromocion[$promocionId] = [
                                'nombre_promocion' => $promocionNombre,
                                'total_uf' => 0,
                                'promo' => $promocion
                            ];
                        }

                        if ($promocion->modo_dscto_promocion == '%') {
                            foreach ($reserva->detalleReserva as $detalle) {
                                if(($detalle->tipo_unidad=='Departamento') || ($detalle->tipo_unidad=='Local')){
                                    $costoPromocionActual += $detalle->precio_detalle_reserva * ($promocion->porcentaje_dscto_promocion / 100);
                                } 
                            }
                        } else {
                            $costoPromocionActual = $promocion->porcentaje_dscto_promocion; 
                        }
                        $costosPorPromocion[$promocionId]['total_uf'] += $costoPromocionActual;
                    }
                 }
            }

            $datos['reservas'] = $reservas;
            $datos['estado'] = 1;
            $datos['costos_por_promocion'] = array_values($costosPorPromocion); // Reindexar el array
            $datos['request'] = $request->all();

        } else {
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos Requeridos';
            $datos['error'] = $error;
            $datos['request'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }
    public function costosPorAnioPorMes(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;
        $costosPorMes = array_fill(1, 12, 0); // Inicializar array para 12 meses con costo 0

        /* VALIDACION CAMPOS */
        if(empty($request->ano)||(int)$request->ano==0){
            $error['ano'] = 'Campo requerido';
            $campos_requeridos = 1;
        }
        if(empty($request->id_empresa)||(int)$request->id_empresa==0){
            $error['id_empresa'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        $id_empresa = $request->id_empresa;
        $filtro_proyecto = array();
        $filtro_proyecto2 = array();
        $ids_proyectos = array();
        
        $filtro_proyecto[] = array('estado',1);

        for($i=0;$i<count($id_empresa);$i++){
            $filtro_proyecto2[] = $id_empresa[$i];
        }
        $proyectos = Proyecto::where($filtro_proyecto)
                                    ->whereIn('id_empresa', $filtro_proyecto2)
                                    ->orderBy('id_empresa', 'ASC')
                                    ->get();
        foreach ($proyectos as $proyecto) {
            $ids_proyectos[]=$proyecto->id;
        }                            

        if($campos_requeridos == 0){
            for ($mes = 1; $mes <= 12; $mes++) {

                $reservas = Reserva::whereIn('id_proyecto', $ids_proyectos)
                                        ->whereYear('fecha_registro', '=', (int) $request->ano)
                                        ->whereMonth('fecha_registro', '=', (int) $mes)
                                        ->with('usuario')
                                        ->with('proyecto')
                                        ->with('detalleReserva')
                                        ->with('reservaPromocion')
                                        ->get();                    

                $totalCostoUFMes = 0;
                foreach ($reservas as $reserva) {
                    foreach ($reserva->reservaPromocion as $reservaPromocion) {
                        $promocion = Promocion::find($reservaPromocion->id_promocion);
                        if ($promocion) {
                            $costoPromocionActual = 0;
                            
                            if ($promocion->modo_dscto_promocion == '%') {
                                foreach ($reserva->detalleReserva as $detalle) {
                                    if(($detalle->tipo_unidad=='Departamento') || ($detalle->tipo_unidad=='Local')){
                                        $costoPromocionActual += $detalle->precio_detalle_reserva * ($promocion->porcentaje_dscto_promocion / 100);
                                    }
                                }
                            } else {
                                $costoPromocionActual = $promocion->porcentaje_dscto_promocion;
                            }
                            $totalCostoUFMes += $costoPromocionActual;
                        }
                    }
                }
                $costosPorMes[$mes] = $totalCostoUFMes;
            }

            $datos['estado'] = 1;
            $datos['costos_por_mes'] = $costosPorMes;
            $datos['request'] = $request->all();

        } else {
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos Requeridos';
            $datos['error'] = $error;
            $datos['request'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }
}
