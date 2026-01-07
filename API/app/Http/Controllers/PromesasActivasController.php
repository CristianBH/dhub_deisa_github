<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Proyecto;
use App\Unidad;
use App\ProyectoMeta;
use App\Desestimiento;
use DateTime;
use Illuminate\Routing\Controller;

class PromesasActivasController extends Controller
{
 
    public function proyectoEstadisticaPromesas(Request $request)
    {

        $fecha_evaluar = $request->ano.'-'.$request->mes.'-01';

        $datos = array();
        $error = array();
        $campos_requeridos = 0;
        if($request->id_proyecto==null){
            $error['id_proyecto'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        if($campos_requeridos==0){
            $proyecto = Proyecto::find($request->id_proyecto);
            if($proyecto->count()){

                $proyecto_id = $proyecto->id;
                $proyecto_nombre = $proyecto->nombre;
                $proyecto_inicio_venta = $proyecto->inicio_venta;
                $proyecto_fecha_termino_venta = $proyecto->fecha_termino_venta;
                $proyecto_fecha_inicio_escritura = $proyecto->fecha_inicio_escritura;
                //$proyecto_proyeccion_meses = $proyecto->proyeccion_meses;

                $filtro_meta = array();
                $filtro_meta[] = array('id_proyecto',$proyecto_id);
                $filtro_meta[] = array('mes',(int)$request->mes);
                $filtro_meta[] = array('ano',(int)$request->ano);
                $filtro_meta[] = array('estado',1);

 
                $proyecto_proyeccion_meses = ProyectoMeta::where($filtro_meta)->first();

                if($proyecto_proyeccion_meses){
                    $proyecto_proyeccion_meses = $proyecto_proyeccion_meses->cantidad;
                }else{
                    $proyecto_proyeccion_meses = 0;
                }
                // var_dump($proyecto);
                $filtro_unidad = array();
                $filtro_unidad[] = array('id_proyecto',$proyecto_id);
                $filtro_unidad[] = array('estado',1);
                $unidades = Unidad::where($filtro_unidad)
                // $unidades = Unidad::where($filtro_unidad)->whereIn('tipo',array('Departamento','Local','LOCAL'))
                                    ->with('estado_unidad')
                                    ->get();

                if($unidades->count()){
                    $fecha_inicio_venta = '';
                    $fecha_termino_venta = '';

                    //$fecha_inicio_escritura = date('Y-m-d');
                    $fecha_inicio_escritura = '2022-12-31';
                    $fecha_termino_escritura = date('Y-m-d',strtotime('1900-01-01'));

                    $unidades_totales = 0;
                    $unidades_disponibles = 0;

                    $unidades_reservas = 0;
                    $unidades_reservas_porcentaje = 0;

                    $unidades_promesas = 0;
                    $unidades_promesas_porcentaje = 0;

                    $unidades_otros = 0;
                    $unidades_otros_porcentaje = 0;

                    $unidades_escriturada = 0;
                    $unidades_escriturada_porcentaje = 0;
                    
                    $unidades_promesas_mes = 0;
                    $unidades_promesas_mes_previo = 0;

                    $unidades_reservas_mes = 0;
                    $unidades_reservas_mes_previo = 0;

                    $vv_promedio_1m = 0;
                    $vv_promedio_2m = 0;
                    $vv_promedio_3m = 0;
                    $vv_promedio_4m = 0;
                    $vv_promedio_5m = 0;
                    $vv_promedio_6m = 0;
                    $vv_promedio_7m = 0;
                    $vv_promedio_8m = 0;
                    $vv_promedio_9m = 0;
                    $vv_promedio_10m = 0;
                    $vv_promedio_11m = 0;
                    $vv_promedio_12m = 0;

                    $total_precio_uf = 0;
                    $total_precio_minimo_inmobiliaria_uf = 0;
                    $total_promesas_precio_uf = 0;
                    $total_promesas_precio_acum_uf = 0;
                    $total_unidades = 0;
                    $total_venta_fecha_uf = 0;

                    $array_meses_reservas = array();
                    $array_meses = array();
                    $array_anos = array();

                    $array_meses_reservas[date("Y")] = array(0,0,0,0,0,0,0,0,0,0,0,0,0);
                    $array_meses_reservas[date("Y")-1] = array(0,0,0,0,0,0,0,0,0,0,0,0,0);

                    $array_meses[date("Y")] = array(0,0,0,0,0,0,0,0,0,0,0,0,0);
                    $array_meses[date("Y")-1] = array(0,0,0,0,0,0,0,0,0,0,0,0,0);

                    foreach ($unidades as $key_unidad => $value_unidad){
                        $unidad_id = $value_unidad->id;
                        $unidad_id_proyecto = $value_unidad->id_proyecto;
                        $unidad_numeto_depto = $value_unidad->numeto_depto;
                        $unidad_tipologia = $value_unidad->tipologia;
                        $unidad_numero_bod = $value_unidad->numero_bod;
                        $unidad_numero_estac = $value_unidad->numero_estac;
                        $unidad_nombre_cliente = $value_unidad->nombre_cliente;
                        $unidad_precio_uf = $value_unidad->precio_uf;
                        $unidad_precio_minimo_inmobiliaria = $value_unidad->precio_minimo_inmobiliaria;
                        $unidad_uf_mt2 = $value_unidad->uf_mt2;
                        $unidad_abono_fecha_uf = $value_unidad->abono_fecha_uf;
                        $unidad_abono_cuenta_corriente_uf = $value_unidad->abono_cuenta_corriente_uf;
                        $unidad_contra_oferta_uf = $value_unidad->contra_oferta_uf;
                        $unidad_contra_promesa_uf = $value_unidad->contra_promesa_uf;
                        $unidad_cuota_cheque_uf = $value_unidad->cuota_cheque_uf;
                        $unidad_cuota_uf = $value_unidad->cuota_uf;
                        $unidad_ahorro_uf = $value_unidad->ahorro_uf;
                        $unidad_subsidio_uf = $value_unidad->subsidio_uf;
                        $unidad_directo_escritura_uf = $value_unidad->directo_escritura_uf;
                        $unidad_credito_uf = $value_unidad->credito_uf;
                        $unidad_pago_credito_hip_uf = $value_unidad->pago_credito_hip_uf;
                        $unidad_fecha_reserva = $value_unidad->fecha_reserva;
                        $unidad_fecha_promesa = $value_unidad->fecha_promesa;
                        $unidad_fecha_vencimineto_promesa = $value_unidad->fecha_vencimineto_promesa;
                        $unidad_fecha_escritura = $value_unidad->fecha_escritura;
                        $unidad_fecha_entrega = $value_unidad->fecha_entrega;
                        $unidad_estado_unidad = $value_unidad->estado_unidad;

                        $total_precio_uf = (float)$total_precio_uf + (float)$unidad_precio_uf;
                        $total_precio_minimo_inmobiliaria_uf = (float)$total_precio_minimo_inmobiliaria_uf + (float)$unidad_precio_minimo_inmobiliaria;
                        

                        if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                            $unidades_totales++;
                        }
                        /** DISPONIBLE */
                        if($unidad_estado_unidad == 1){
                            if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                $unidades_disponibles++;
                            }
                        }
                        /** RESERVAS */
                        if($unidad_estado_unidad == 2){
                            if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                $unidades_reservas++;
                            }
                        }
                        /** PROMESA */
                        if($unidad_estado_unidad == 3){
                            if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                $unidades_promesas++;
                            }

                            if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($fecha_evaluar)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($fecha_evaluar)))
                            {
                                if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                    $unidades_promesas_mes++;
                                }
                                $total_promesas_precio_uf = (int)$total_promesas_precio_uf + (int)$value_unidad->precio_uf;
                            }
                            

                            $mes_previo = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 1 month")); 
                            if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($mes_previo)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($mes_previo)))
                            {
                                if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                    $unidades_promesas_mes_previo++;
                                }
                            }
                            
                            if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                if($unidad_fecha_promesa!='0000-00-00'){
                                    if(!isset($array_meses[date('Y',strtotime($unidad_fecha_promesa))])){
                                        $array_meses[date('Y',strtotime($unidad_fecha_promesa))] = array();
                                        $array_anos[] = (int)date('Y',strtotime($unidad_fecha_promesa));
                                        for ($m=1; $m <= 12; $m++) {
                                            if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y') && $m > date('m')) $array_meses;
                                            else $array_meses[date('Y',strtotime($unidad_fecha_promesa))][$m]=0;
                                        }
                                    }
                                    $array_meses[date('Y',strtotime($unidad_fecha_promesa))][(int)date('m',strtotime($unidad_fecha_promesa))]++;

                                    //array reserva
                                    if(!isset($array_meses_reservas[date('Y',strtotime($unidad_fecha_reserva))])){
                                        $array_meses_reservas[date('Y',strtotime($unidad_fecha_reserva))] = array();
                                        $array_anos[] = (int)date('Y',strtotime($unidad_fecha_reserva));
                                        for ($m=1; $m <= 12; $m++) {
                                            if(date('Y',strtotime($unidad_fecha_reserva)) == date('Y') && $m > date('m')) $array_meses_reservas;
                                            else $array_meses_reservas[date('Y',strtotime($unidad_fecha_reserva))][$m]=0;
                                        }
                                    }
                                    $array_meses_reservas[date('Y',strtotime($unidad_fecha_reserva))][(int)date('m',strtotime($unidad_fecha_reserva))]++;

                                    if(strtotime($unidad_fecha_promesa) <= strtotime($fecha_evaluar)){
                                        $total_venta_fecha_uf += (int)$value_unidad->precio_uf;
                                    }
                                }
                            }
                            $total_promesas_precio_acum_uf = (int)$total_promesas_precio_acum_uf + (int)$value_unidad->precio_uf;

                            if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                // promedio 3m
                                // promedio 5m
                                $fecha1 = $fecha_evaluar;
                                $fecha2 = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 1 month")); 
                                $fecha3 = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 2 month")); 
                                $fecha4 = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 3 month")); 
                                $fecha5 = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 4 month")); 
                                $fecha6 = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 5 month")); 
                                $fecha7 = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 6 month")); 
                                $fecha8 = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 7 month")); 
                                $fecha9 = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 8 month")); 
                                $fecha10 = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 9 month")); 
                                $fecha11 = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 10 month")); 
                                $fecha12 = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 11 month")); 
                                // $vv_promedio_3m = 0;

                                if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($fecha1)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($fecha1))){
                                    $vv_promedio_1m++;
                                    $vv_promedio_2m++;
                                    $vv_promedio_3m++;
                                    $vv_promedio_4m++;
                                    $vv_promedio_5m++;
                                    $vv_promedio_6m++;
                                    $vv_promedio_7m++;
                                    $vv_promedio_8m++;
                                    $vv_promedio_9m++;
                                    $vv_promedio_10m++;
                                    $vv_promedio_11m++;
                                    $vv_promedio_12m++;
                                }
                                if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($fecha2)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($fecha2))){
                                    $vv_promedio_2m++;
                                    $vv_promedio_3m++;
                                    $vv_promedio_4m++;
                                    $vv_promedio_5m++;
                                    $vv_promedio_6m++;
                                    $vv_promedio_7m++;
                                    $vv_promedio_8m++;
                                    $vv_promedio_9m++;
                                    $vv_promedio_10m++;
                                    $vv_promedio_11m++;
                                    $vv_promedio_12m++;
                                }
                                if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($fecha3)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($fecha3))){
                                    $vv_promedio_3m++;
                                    $vv_promedio_4m++;
                                    $vv_promedio_5m++;
                                    $vv_promedio_6m++;
                                    $vv_promedio_7m++;
                                    $vv_promedio_8m++;
                                    $vv_promedio_9m++;
                                    $vv_promedio_10m++;
                                    $vv_promedio_11m++;
                                    $vv_promedio_12m++;
                                }
                                if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($fecha4)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($fecha4))){
                                    $vv_promedio_4m++;
                                    $vv_promedio_5m++;
                                    $vv_promedio_6m++;
                                    $vv_promedio_7m++;
                                    $vv_promedio_8m++;
                                    $vv_promedio_9m++;
                                    $vv_promedio_10m++;
                                    $vv_promedio_11m++;
                                    $vv_promedio_12m++;
                                }
                                if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($fecha5)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($fecha5))){
                                    $vv_promedio_5m++;
                                    $vv_promedio_6m++;
                                    $vv_promedio_7m++;
                                    $vv_promedio_8m++;
                                    $vv_promedio_9m++;
                                    $vv_promedio_10m++;
                                    $vv_promedio_11m++;
                                    $vv_promedio_12m++;
                                }
                                if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($fecha6)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($fecha6))){
                                    $vv_promedio_6m++;
                                    $vv_promedio_7m++;
                                    $vv_promedio_8m++;
                                    $vv_promedio_9m++;
                                    $vv_promedio_10m++;
                                    $vv_promedio_11m++;
                                    $vv_promedio_12m++;
                                }
                                if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($fecha7)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($fecha7))){
                                    $vv_promedio_7m++;
                                    $vv_promedio_8m++;
                                    $vv_promedio_9m++;
                                    $vv_promedio_10m++;
                                    $vv_promedio_11m++;
                                    $vv_promedio_12m++;
                                }
                                if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($fecha8)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($fecha8))){
                                    $vv_promedio_8m++;
                                    $vv_promedio_9m++;
                                    $vv_promedio_10m++;
                                    $vv_promedio_11m++;
                                    $vv_promedio_12m++;
                                }
                                if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($fecha9)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($fecha9))){
                                    $vv_promedio_9m++;
                                    $vv_promedio_10m++;
                                    $vv_promedio_11m++;
                                    $vv_promedio_12m++;
                                }
                                if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($fecha10)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($fecha10))){
                                    $vv_promedio_10m++;
                                    $vv_promedio_11m++;
                                    $vv_promedio_12m++;
                                }
                                if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($fecha11)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($fecha11))){
                                    $vv_promedio_11m++;
                                    $vv_promedio_12m++;
                                }
                                if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($fecha12)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($fecha12))){
                                    $vv_promedio_12m++;
                                }
                            }

                            if(date('Y',strtotime($unidad_fecha_reserva)) == date('Y', strtotime($fecha_evaluar)) && date('m',strtotime($unidad_fecha_reserva)) == date('m', strtotime($fecha_evaluar)))
                            {
                                if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                    $unidades_reservas_mes++;
                                }
                            }
                            
                            $mes_previo = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 1 month")); 
                            if(date('Y',strtotime($unidad_fecha_reserva)) == date('Y', strtotime($mes_previo)) && date('m',strtotime($unidad_fecha_reserva)) == date('m', strtotime($mes_previo)))
                            {
                                if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                    $unidades_reservas_mes_previo++;
                                }
                            }
                        }
                        /** ESCRITURA */
                        if($unidad_estado_unidad == 4){
                            if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                $unidades_escriturada++;

                                $total_promesas_precio_acum_uf = (int)$total_promesas_precio_acum_uf + (int)$value_unidad->precio_uf;

                                if(strtotime($fecha_inicio_escritura) > strtotime($unidad_fecha_escritura)){
                                    $fecha_inicio_escritura = $unidad_fecha_escritura;
                                }
                                if(strtotime($fecha_termino_escritura) < strtotime($unidad_fecha_escritura)){
                                    $fecha_termino_escritura = $unidad_fecha_escritura;
                                }

                                if($unidad_fecha_promesa=='0000-00-00'){
                                    $fecha_usar = $unidad_fecha_escritura;
                                }else{
                                    $fecha_usar = $unidad_fecha_promesa;
                                }

                                if($fecha_usar!='0000-00-00'){
                                    if(!isset($array_meses[date('Y',strtotime($fecha_usar))]))
                                    {
                                        $array_meses[date('Y',strtotime($fecha_usar))] = array();
                                        $array_anos[] = (int)date('Y',strtotime($fecha_usar));
                                        for ($m=1; $m <= 12; $m++) {
                                            if(date('Y',strtotime($fecha_usar)) == date('Y') && $m > date('m')) $array_meses;
                                            else $array_meses[date('Y',strtotime($fecha_usar))][$m]=0;
                                        }
                                    }
                                    $array_meses[date('Y',strtotime($fecha_usar))][(int)date('m',strtotime($fecha_usar))]++;   
                                    
                                    //array reserva
                                    if(!isset($array_meses_reservas[date('Y',strtotime($unidad_fecha_reserva))])){
                                        $array_meses_reservas[date('Y',strtotime($unidad_fecha_reserva))] = array();
                                        $array_anos[] = (int)date('Y',strtotime($unidad_fecha_reserva));
                                        for ($m=1; $m <= 12; $m++) {
                                            if(date('Y',strtotime($unidad_fecha_reserva)) == date('Y') && $m > date('m')) $array_meses_reservas;
                                            else $array_meses_reservas[date('Y',strtotime($unidad_fecha_reserva))][$m]=0;
                                        }
                                    }
                                    $array_meses_reservas[date('Y',strtotime($unidad_fecha_reserva))][(int)date('m',strtotime($unidad_fecha_reserva))]++;

                                    if(strtotime($fecha_usar) <= strtotime($fecha_evaluar)){
                                        $total_venta_fecha_uf += (int)$value_unidad->precio_uf;
                                    }
                                }
                            }

                            if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($fecha_evaluar)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($fecha_evaluar)))
                            {
                                if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                    $unidades_promesas_mes++;
                                }
                                $total_promesas_precio_uf = (int)$total_promesas_precio_uf + (int)$value_unidad->precio_uf;
                            }
                            

                            $mes_previo = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 1 month")); 
                            if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($mes_previo)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($mes_previo)))
                            {
                                if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                    $unidades_promesas_mes_previo++;
                                }
                            }

                            if(date('Y',strtotime($unidad_fecha_reserva)) == date('Y', strtotime($fecha_evaluar)) && date('m',strtotime($unidad_fecha_reserva)) == date('m', strtotime($fecha_evaluar)))
                            {
                                if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                    $unidades_reservas_mes++;
                                }
                            }
                            
                            $mes_previo = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 1 month")); 
                            if(date('Y',strtotime($unidad_fecha_reserva)) == date('Y', strtotime($mes_previo)) && date('m',strtotime($unidad_fecha_reserva)) == date('m', strtotime($mes_previo)))
                            {
                                if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                    $unidades_reservas_mes_previo++;
                                }
                            }

                            if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                // promedio 3m
                                // promedio 5m
                                $fecha1 = $fecha_evaluar;
                                $fecha2 = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 1 month")); 
                                $fecha3 = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 2 month")); 
                                $fecha4 = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 3 month")); 
                                $fecha5 = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 4 month")); 
                                $fecha6 = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 5 month")); 
                                $fecha7 = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 6 month")); 
                                $fecha8 = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 7 month")); 
                                $fecha9 = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 8 month")); 
                                $fecha10 = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 9 month")); 
                                $fecha11 = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 10 month")); 
                                $fecha12 = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 11 month")); 
                                // $vv_promedio_3m = 0;

                                if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($fecha1)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($fecha1))){
                                    $vv_promedio_1m++;
                                    $vv_promedio_2m++;
                                    $vv_promedio_3m++;
                                    $vv_promedio_4m++;
                                    $vv_promedio_5m++;
                                    $vv_promedio_6m++;
                                    $vv_promedio_7m++;
                                    $vv_promedio_8m++;
                                    $vv_promedio_9m++;
                                    $vv_promedio_10m++;
                                    $vv_promedio_11m++;
                                    $vv_promedio_12m++;
                                }
                                if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($fecha2)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($fecha2))){
                                    $vv_promedio_2m++;
                                    $vv_promedio_3m++;
                                    $vv_promedio_4m++;
                                    $vv_promedio_5m++;
                                    $vv_promedio_6m++;
                                    $vv_promedio_7m++;
                                    $vv_promedio_8m++;
                                    $vv_promedio_9m++;
                                    $vv_promedio_10m++;
                                    $vv_promedio_11m++;
                                    $vv_promedio_12m++;
                                }
                                if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($fecha3)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($fecha3))){
                                    $vv_promedio_3m++;
                                    $vv_promedio_4m++;
                                    $vv_promedio_5m++;
                                    $vv_promedio_6m++;
                                    $vv_promedio_7m++;
                                    $vv_promedio_8m++;
                                    $vv_promedio_9m++;
                                    $vv_promedio_10m++;
                                    $vv_promedio_11m++;
                                    $vv_promedio_12m++;
                                }
                                if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($fecha4)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($fecha4))){
                                    $vv_promedio_4m++;
                                    $vv_promedio_5m++;
                                    $vv_promedio_6m++;
                                    $vv_promedio_7m++;
                                    $vv_promedio_8m++;
                                    $vv_promedio_9m++;
                                    $vv_promedio_10m++;
                                    $vv_promedio_11m++;
                                    $vv_promedio_12m++;
                                }
                                if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($fecha5)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($fecha5))){
                                    $vv_promedio_5m++;
                                    $vv_promedio_6m++;
                                    $vv_promedio_7m++;
                                    $vv_promedio_8m++;
                                    $vv_promedio_9m++;
                                    $vv_promedio_10m++;
                                    $vv_promedio_11m++;
                                    $vv_promedio_12m++;
                                }
                                if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($fecha6)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($fecha6))){
                                    $vv_promedio_6m++;
                                    $vv_promedio_7m++;
                                    $vv_promedio_8m++;
                                    $vv_promedio_9m++;
                                    $vv_promedio_10m++;
                                    $vv_promedio_11m++;
                                    $vv_promedio_12m++;
                                }
                                if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($fecha7)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($fecha7))){
                                    $vv_promedio_7m++;
                                    $vv_promedio_8m++;
                                    $vv_promedio_9m++;
                                    $vv_promedio_10m++;
                                    $vv_promedio_11m++;
                                    $vv_promedio_12m++;
                                }
                                if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($fecha8)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($fecha8))){
                                    $vv_promedio_8m++;
                                    $vv_promedio_9m++;
                                    $vv_promedio_10m++;
                                    $vv_promedio_11m++;
                                    $vv_promedio_12m++;
                                }
                                if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($fecha9)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($fecha9))){
                                    $vv_promedio_9m++;
                                    $vv_promedio_10m++;
                                    $vv_promedio_11m++;
                                    $vv_promedio_12m++;
                                }
                                if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($fecha10)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($fecha10))){
                                    $vv_promedio_10m++;
                                    $vv_promedio_11m++;
                                    $vv_promedio_12m++;
                                }
                                if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($fecha11)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($fecha11))){
                                    $vv_promedio_11m++;
                                    $vv_promedio_12m++;
                                }
                                if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y', strtotime($fecha12)) && date('m',strtotime($unidad_fecha_promesa)) == date('m', strtotime($fecha12))){
                                    $vv_promedio_12m++;
                                }
                            }
                        }
                        /** Reserva Firmada */
                        if($unidad_estado_unidad == 5){
                            if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                $unidades_reservas++;

                                if($unidad_fecha_reserva!='0000-00-00'){
                                    if(!isset($array_meses_reservas[date('Y',strtotime($unidad_fecha_reserva))])){
                                        $array_meses_reservas[date('Y',strtotime($unidad_fecha_reserva))] = array();
                                        for ($m=1; $m <= 12; $m++) {
                                            if(date('Y',strtotime($unidad_fecha_reserva)) == date('Y') && $m > date('m')) $array_meses_reservas;
                                            else $array_meses_reservas[date('Y',strtotime($unidad_fecha_reserva))][$m]=0;
                                        }
                                    }
                                    $array_meses_reservas[date('Y',strtotime($unidad_fecha_reserva))][(int)date('m',strtotime($unidad_fecha_reserva))]++;

                                    //add array promesas
                                    /*
                                    if(!isset($array_meses[date('Y',strtotime($unidad_fecha_reserva))])){
                                        $array_meses[date('Y',strtotime($unidad_fecha_reserva))] = array();
                                        $array_anos[] = (int)date('Y',strtotime($unidad_fecha_reserva));
                                        for ($m=1; $m <= 12; $m++) {
                                            if(date('Y',strtotime($unidad_fecha_reserva)) == date('Y') && $m > date('m')) $array_meses;
                                            else $array_meses[date('Y',strtotime($unidad_fecha_reserva))][$m]=0;
                                        }
                                    }
                                    */
                                }
                            }

                            if(date('Y',strtotime($unidad_fecha_reserva)) == date('Y', strtotime($fecha_evaluar)) && date('m',strtotime($unidad_fecha_reserva)) == date('m', strtotime($fecha_evaluar)))
                            {
                                if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                    $unidades_reservas_mes++;
                                }
                            }
                            
                            $mes_previo = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 1 month")); 
                            if(date('Y',strtotime($unidad_fecha_reserva)) == date('Y', strtotime($mes_previo)) && date('m',strtotime($unidad_fecha_reserva)) == date('m', strtotime($mes_previo)))
                            {
                                if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                    $unidades_reservas_mes_previo++;
                                }
                            }

                            
                        }
                        /** Reserva Aprobada */
                        if($unidad_estado_unidad == 6){
                            if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                $unidades_reservas++;

                                if($unidad_fecha_reserva!='0000-00-00'){
                                    if(!isset($array_meses_reservas[date('Y',strtotime($unidad_fecha_reserva))])){
                                        $array_meses_reservas[date('Y',strtotime($unidad_fecha_reserva))] = array();
                                        for ($m=1; $m <= 12; $m++) {
                                            if(date('Y',strtotime($unidad_fecha_reserva)) == date('Y') && $m > date('m')) $array_meses_reservas;
                                            else $array_meses_reservas[date('Y',strtotime($unidad_fecha_reserva))][$m]=0;
                                        }
                                    }
                                    $array_meses_reservas[date('Y',strtotime($unidad_fecha_reserva))][(int)date('m',strtotime($unidad_fecha_reserva))]++;

                                    //add array promesas
                                    /*
                                    if(!isset($array_meses[date('Y',strtotime($unidad_fecha_reserva))])){
                                        $array_meses[date('Y',strtotime($unidad_fecha_reserva))] = array();
                                        $array_anos[] = (int)date('Y',strtotime($unidad_fecha_reserva));
                                        for ($m=1; $m <= 12; $m++) {
                                            if(date('Y',strtotime($unidad_fecha_reserva)) == date('Y') && $m > date('m')) $array_meses;
                                            else $array_meses[date('Y',strtotime($unidad_fecha_reserva))][$m]=0;
                                        }
                                    }
                                    */
                                }
                            }

                            if(date('Y',strtotime($unidad_fecha_reserva)) == date('Y', strtotime($fecha_evaluar)) && date('m',strtotime($unidad_fecha_reserva)) == date('m', strtotime($fecha_evaluar)))
                            {
                                if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                    $unidades_reservas_mes++;
                                }
                            }

                            $mes_previo = date("Y-m-d",strtotime(date('Y-m-d',strtotime($fecha_evaluar))."- 1 month")); 
                            if(date('Y',strtotime($unidad_fecha_reserva)) == date('Y', strtotime($mes_previo)) && date('m',strtotime($unidad_fecha_reserva)) == date('m', strtotime($mes_previo)))
                            {
                                if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                    $unidades_reservas_mes_previo++;
                                }
                            }
                        }
                        /** Bloqueado Broker */
                        if($unidad_estado_unidad == 7){
                            if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                $unidades_otros++;
                            }
                        }
                        /** Pre-Reservado Broker */
                        if($unidad_estado_unidad == 8){
                            if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                $unidades_otros++;
                            }
                        }
                        /** Bloqueado */
                        if($unidad_estado_unidad == 9){
                            if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                $unidades_otros++;
                            }
                        }
                        
                    }

                    /* METAS */ 
                    $filtro_meta = array();
                    $filtro_meta[] = array('id_proyecto',$request->id_proyecto);                                        
                    $filtro_meta[] = array('estado',1);

                    $array_anos[] = (int)$request->ano;

                    $array_anos = array_unique($array_anos);
                    asort($array_anos);
                    $datos['metas_anos'] = $array_anos;
                    $datos['metas'] = ProyectoMeta::where($filtro_meta)->whereIn('ano',$array_anos)->get();
                    
                    $datos['estado'] = 1;

                    /** box izq */
                    
                    // inicio venta
                    $datos['inicio_venta'] = !is_null($proyecto->inicio_venta)?$proyecto->inicio_venta:'0000-00-00';
                    // termino venta
                    $datos['fecha_termino_venta'] = !is_null($proyecto->fecha_termino_venta)?$proyecto->fecha_termino_venta:'0000-00-00';
                    $datos['fecha_inicio_escritura'] = $proyecto->fecha_inicio_escritura;

                    //DESESTIMIENTOS

                    $filtro_des = array();
                    $filtro_des[] = array('desestimiento.id_proyecto',$request->id_proyecto);                                        
                    //$filtro_des[] = array('desestimiento.fecha_ingreso',1);
                    $desestimientos = Desestimiento::where('desestimiento.id_proyecto', $request->id_proyecto)
                                                        ->whereMonth('desestimiento.fecha_ingreso', '=', $request->mes)
                                                        ->whereYear('desestimiento.fecha_ingreso', '=', $request->ano)
                    ->get();
                    //->toSql();
                    $datos['desestimientos'] = $desestimientos;


                    
                    if(!isset($request->meses_promedio_custom)){
                        $vv_meses_promedio_custom = 1;
                    }else{
                        $vv_meses_promedio_custom = $request->meses_promedio_custom;
                    }
                    $promedios_meses = array('',$vv_promedio_1m,$vv_promedio_2m,$vv_promedio_3m,$vv_promedio_4m,$vv_promedio_5m,$vv_promedio_6m,$vv_promedio_7m,$vv_promedio_8m,$vv_promedio_9m,$vv_promedio_10m,$vv_promedio_11m,$vv_promedio_12m);
                    // vv_promedio_3m
                    $datos['vv_promedio_3m'] = round(($promedios_meses[$vv_meses_promedio_custom]/$vv_meses_promedio_custom),2);
                    if($datos['vv_promedio_3m']==0){
                        $meses_proyeccion_3m = 0;
                    }else{
                        $meses_proyeccion_3m = round(($unidades_disponibles / $datos['vv_promedio_3m']), 0);
                    }
                    $datos['vv_salida_3m'] = date("Y-m", strtotime(date('Y-m-d')."+ ".$meses_proyeccion_3m." month"));

                    // vv_promedio_5m
                    $datos['vv_promedio_5m'] = round(($vv_promedio_5m/5),2);
                    if($datos['vv_promedio_5m']==0){
                        $meses_proyeccion_5m = 0;
                    }else{
                        $meses_proyeccion_5m = round(($unidades_disponibles / $datos['vv_promedio_5m']), 0);
                    }                    
                    $datos['vv_salida_5m'] = date("Y-m",strtotime(date('Y-m-d')."+ ".$meses_proyeccion_5m." month"));

                    $datos['meses_venta_5_proyeccion'] = $meses_proyeccion_5m;
                    $datos['meses_venta_custom_proyeccion'] = $meses_proyeccion_3m;
                    $datos['vv_meses_promedio_custom'] = $vv_meses_promedio_custom;
                    
                    // unidades stok
                    $datos['unidades_disponibles'] = $unidades_disponibles;

                    // unidades totale
                    $datos['unidades_totales'] = $unidades_totales;

                    // unidades promesa
                    $datos['unidades_promesas'] = $unidades_promesas;
                    
                    // % promesas
                    $unidades_promesas_porcentaje = round( (($unidades_promesas*100)/$unidades_totales) , 2);
                    $datos['unidades_promesas_porcentaje'] = $unidades_promesas_porcentaje;

                    // reservas
                    $datos['unidades_reservas'] = $unidades_reservas;
                    // % reservas
                    $unidades_reservas_porcentaje = round( (($unidades_reservas*100)/$unidades_totales) , 2);
                    $datos['unidades_reservas_porcentaje'] = $unidades_reservas_porcentaje;

                    // otros
                    $datos['unidades_otros'] = $unidades_otros;
                    // % otros
                    $unidades_otros_porcentaje = round( (($unidades_otros*100)/$unidades_totales) , 2);
                    $datos['unidades_otros_porcentaje'] = $unidades_otros_porcentaje;
                    
                    $datos['unidades_escriturada'] = (int)$unidades_escriturada;
                    $datos['unidades_escriturada_porcentaje'] = round( (($unidades_escriturada*100)/$unidades_totales) , 2);


                    /** box superior */
                    // promesa del mes
                    $datos['unidades_promesas_mes'] = $unidades_promesas_mes;
                    // promesas mes previo
                    $datos['unidades_promesas_mes_previo'] = $unidades_promesas_mes_previo;

                    // reservas del mes
                    $datos['unidades_reservas_mes'] = $unidades_reservas_mes;
                    // reservas mes previo
                    $datos['unidades_reservas_mes_previo'] = $unidades_reservas_mes_previo;
                    
                    //presupuesto mes (meses)
                    $datos['presupuesto_mes'] = $proyecto_proyeccion_meses;
                    
                    // % cumplimiento del mes
                    $cumplimiento_mes_porentaje = 0;
                    if($proyecto_proyeccion_meses==0)
                    {
                        $cumplimiento_mes_porentaje = 0;
                    }else{
                        $cumplimiento_mes_porentaje = round( (($unidades_promesas_mes*100)/$proyecto_proyeccion_meses) ,2);
                    }
                    $datos['cumplimiento_mes_porentaje'] = $cumplimiento_mes_porentaje;


                    /** box bottom 1 totales UF*/
                    // total_bruto
                    $datos['total_bruto'] = $total_promesas_precio_uf;
                    
                    // total_neto
                    $datos['total_neto'] = $total_promesas_precio_uf;

                    // presupuesto mes (uf)
                    //(costo total uf / cantidad unidades) * presupuesto mes = presupuesto mes 
                    $presupuesto_mes_uf=0;
                    if($proyecto_proyeccion_meses == 0)
                    {
                        $presupuesto_mes_uf = 0;
                    }else{
                        $presupuesto_mes_uf = round( (($total_precio_uf / $unidades_totales) * $proyecto_proyeccion_meses),2);
                    }
                    $datos['presupuesto_mes_uf'] = $presupuesto_mes_uf;

                    //CUMPLIMIENTO MES (%)
                    $cumplimiento_mes_porcentaje=0;
                    if($proyecto_proyeccion_meses == 0)
                    {
                        $cumplimiento_mes_porcentaje = 0;
                    }else{
                        $cumplimiento_mes_porcentaje = round( (($total_promesas_precio_uf * 100) / $presupuesto_mes_uf),2);
                    }
                    
                    $datos['cumplimiento_mes_porcentaje'] = $cumplimiento_mes_porcentaje;

                    /** box bottom 2 acumilado UF*/
                    // acumulado_real
                    $datos['acumulado_real'] = $total_promesas_precio_acum_uf;

                    // presupuesto_acumulado
                    $dateDifference_str = abs(strtotime(date("Y-m-d")) - strtotime($datos['inicio_venta']));
                    $meses_desde_inicio = floor(($dateDifference_str) / (30 * 60 * 60 * 24));

                    $presupuesto_acumulado=0;
                    $presupuesto_acumulado = round( (($total_precio_minimo_inmobiliaria_uf / $unidades_totales) * (int)$proyecto_proyeccion_meses * (int)$meses_desde_inicio),2);

                    if($presupuesto_acumulado>$total_precio_minimo_inmobiliaria_uf){
                        $datos['presupuesto_acumulado'] = $total_precio_minimo_inmobiliaria_uf;
                    }else{
                        $datos['presupuesto_acumulado'] = $presupuesto_acumulado;
                    }

                    
                    
                    //meses_venta_proyectados
                    $dateDifference_str2 = abs(strtotime($datos["fecha_termino_venta"]) - strtotime($datos['inicio_venta']));
                    $meses_venta_proyectados = floor(($dateDifference_str2) / (30 * 60 * 60 * 24));

                    $presupuesto_acumulado_fecha = round( (($total_precio_minimo_inmobiliaria_uf / $unidades_totales) * (int)$proyecto_proyeccion_meses * (int)$meses_venta_proyectados),2);

                    $datos['-total_precio_minimo_inmobiliaria_uf'] = $total_precio_minimo_inmobiliaria_uf; 
                    $datos['-proyecto_proyeccion_meses'] = (int)$proyecto_proyeccion_meses; 

                    $datos['meses_desde_inicio'] = (int)$meses_desde_inicio; 
                    $datos['meses_venta_proyectados'] = (int)$meses_venta_proyectados; 
                    //$datos['unidades_totales'] = $unidades_totales; 
                    $datos['unidades_vendidas'] = (int)$unidades_promesas + (int)$unidades_escriturada; 
                    $datos['total_venta_fecha_uf'] = $total_venta_fecha_uf; 
                    $datos['presupuesto_acumulado_fecha'] = $presupuesto_acumulado_fecha; 

                    // porcentaje_presupuest_acumulado
                    $porcentaje_presupuest_acumulado = 0;
                    if(!empty($datos['presupuesto_acumulado']))
                        $porcentaje_presupuest_acumulado = round( (($total_promesas_precio_acum_uf*100)/$datos['presupuesto_acumulado']) ,2);
                    $datos['porcentaje_presupuest_acumulado'] = $porcentaje_presupuest_acumulado;

                    $datos['promesas_periodo'] = $array_meses;    
                    $datos['reservas_periodo'] = $array_meses_reservas; 

                }else{
                    $datos['estado'] = 0;
                    $datos['msg'] = 'Unidades no encontradas';   
                }
            }
        }
        else
        {
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos Requeridos';
            $datos['error'] = $error;
            $datos['request'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }

    public function consolidadoEstadisticaPromesas(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;
        if($request->id_empresa==null){
            $error['id_empresa'] = 'Campo requerido';
            $campos_requeridos = 1;
        }
        if($campos_requeridos==0){
            $id_empresa = $request->id_empresa;
            $acum_presupuesto_promesa=array(0,0,0,0,0,0,0,0,0,0,0,0);
            $presupuesto_promesa_mes = 0;
            $presupuesto_promesa_ano=0;

            $filtro_proyecto = array();
            $filtro_proyecto2 = array();
            
            $filtro_proyecto[] = array('estado',1);

            for($i=0;$i<count($id_empresa);$i++){
                // $filtro_proyecto2[] = array('id_empresa',$id_empresa[$i]);
                $filtro_proyecto2[] = $id_empresa[$i];
            }
            $proyectos = Proyecto::where($filtro_proyecto)
                                        ->whereIn('id_empresa', $filtro_proyecto2)
                                        ->orderBy('id_empresa', 'ASC')
                                        ->get();

            //$datos['query'] = $proyectos;
            
            foreach($proyectos as $key_proyecto => $value_proyecto){

                //$acum_presupuesto_promesa = $acum_presupuesto_promesa + $value_proyecto->proyeccion_meses;

                $filtro_unidad = array();
                $filtro_unidad[] = array('id_proyecto',$value_proyecto->id);
                $filtro_unidad[] = array('estado',1);
                $unidades = Unidad::where($filtro_unidad)
                                    ->with('estado_unidad')
                                    //->whereYear('unidad.fecha_promesa', '=', $request->ano)
                                    ->get();

                $acum_precio_promesa_anteriores = 0;
                //$acum_precio_escritura_anteriores = 0;
                $promesas_periodo=array();
                $unidades_promesas_acum=0;
                $unidades_promesas_acum_todas=0;
                $unidades_acum=0;
                $unidades_acum_secund=0;
                $unidades_disponibles_acum=0;
                $total_promesas_precio_uf=0;
                $total_escrituras_precio_uf=0;
                $total_precio_uf = 0;
                $total_precio_uf_principales = 0;
                $total_precio_uf_secundarias = 0;
                $total_precio_minimo_inmobiliaria_uf = 0;
                $array_meses = array();
                $array_precio = array();
                $array_precio_escritura = array();
                $array_anos = array();

                $array_meses[date("Y")] = array(0,0,0,0,0,0,0,0,0,0,0,0,0);
                $array_precio[date("Y")] = array(0,0,0,0,0,0,0,0,0,0,0,0,0);
                $array_meses[date("Y")-1] = array(0,0,0,0,0,0,0,0,0,0,0,0,0);
                $array_precio[date("Y")-1] = array(0,0,0,0,0,0,0,0,0,0,0,0,0);



                if($unidades->count()){
                    foreach ($unidades as $key_unidad => $value_unidad){
                        $total_precio_uf += (float)$value_unidad->precio_uf;
                        $total_precio_minimo_inmobiliaria_uf += (float)$value_unidad->precio_minimo_inmobiliaria;

                        //** DISPONIBLE **
                        if($value_unidad->estado_unidad == 1){
                            if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                $unidades_disponibles_acum++;
                            }
                        }

                        //** PROMESA **
                        if($value_unidad->estado_unidad == 3){
                            $unidad_fecha_promesa = $value_unidad->fecha_promesa;
                            if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                if(date('Y',strtotime($unidad_fecha_promesa))==$request->ano){
                                    $unidades_promesas_acum++;

                                    if(!isset($array_meses[date('Y',strtotime($unidad_fecha_promesa))])){
                                        $array_meses[date('Y',strtotime($unidad_fecha_promesa))] = array();
                                        $array_anos[] = (int)date('Y',strtotime($unidad_fecha_promesa));
                                        for ($m=1; $m <= 12; $m++) {
                                            if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y') && $m > date('m')){
                                                $array_meses;
                                            }else{
                                                $array_meses[date('Y',strtotime($unidad_fecha_promesa))][$m]=0;
                                                $array_precio[date('Y',strtotime($unidad_fecha_promesa))][$m]=0;
                                            }  
                                        }
                                    }
                                    if(!isset($array_meses[date('Y',strtotime($unidad_fecha_promesa))][(int)date('m',strtotime($unidad_fecha_promesa))])){
                                        $array_meses[date('Y',strtotime($unidad_fecha_promesa))][(int)date('m',strtotime($unidad_fecha_promesa))]=0;
                                    }
                                    $array_meses[date('Y',strtotime($unidad_fecha_promesa))][(int)date('m',strtotime($unidad_fecha_promesa))]++;
                                    $array_precio[date('Y',strtotime($unidad_fecha_promesa))][(int)date('m',strtotime($unidad_fecha_promesa))] += (int)$value_unidad->precio_uf;
                                }else{
                                    $acum_precio_promesa_anteriores+=(int)$value_unidad->precio_uf;
                                }
                                $unidades_promesas_acum_todas++;
                            }else{
                                if(date('Y',strtotime($unidad_fecha_promesa))==$request->ano){
                                    if(!isset($array_meses[date('Y',strtotime($unidad_fecha_promesa))])){
                                        $array_meses[date('Y',strtotime($unidad_fecha_promesa))] = array();
                                        $array_anos[] = (int)date('Y',strtotime($unidad_fecha_promesa));
                                        for ($m=1; $m <= 12; $m++) {
                                            if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y') && $m > date('m')){
                                                $array_precio;
                                            }else{
                                                $array_meses[date('Y',strtotime($unidad_fecha_promesa))][$m]=0;
                                                $array_precio[date('Y',strtotime($unidad_fecha_promesa))][$m]=0;
                                            }  
                                        }
                                    }
                                    $array_precio[date('Y',strtotime($unidad_fecha_promesa))][(int)date('m',strtotime($unidad_fecha_promesa))] += (int)$value_unidad->precio_uf;
                                }else{
                                    $acum_precio_promesa_anteriores+=(int)$value_unidad->precio_uf;
                                }
                            }
                            if(date('Y',strtotime($unidad_fecha_promesa))==$request->ano){
                                $total_promesas_precio_uf = (int)$total_promesas_precio_uf + (int)$value_unidad->precio_uf;
                            }
                        }

                        //** ESCRITURA **
                        if($value_unidad->estado_unidad == 4){
                            $unidad_fecha_promesa = $value_unidad->fecha_promesa;
                            if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                                if(date('Y',strtotime($unidad_fecha_promesa))==$request->ano){
                                    $unidades_promesas_acum++;

                                    if(!isset($array_meses[date('Y',strtotime($unidad_fecha_promesa))])){
                                        $array_meses[date('Y',strtotime($unidad_fecha_promesa))] = array();
                                        $array_anos[] = (int)date('Y',strtotime($unidad_fecha_promesa));
                                        for ($m=1; $m <= 12; $m++) {
                                            if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y') && $m > date('m')){
                                                $array_meses;
                                            }else{
                                                $array_meses[date('Y',strtotime($unidad_fecha_promesa))][$m]=0;
                                                $array_precio[date('Y',strtotime($unidad_fecha_promesa))][$m]=0;
                                            }  
                                        }
                                    }
                                    if(!isset($array_meses[date('Y',strtotime($unidad_fecha_promesa))][(int)date('m',strtotime($unidad_fecha_promesa))])){
                                        $array_meses[date('Y',strtotime($unidad_fecha_promesa))][(int)date('m',strtotime($unidad_fecha_promesa))]=0;
                                    }
                                    $array_meses[date('Y',strtotime($unidad_fecha_promesa))][(int)date('m',strtotime($unidad_fecha_promesa))]++;
                                    $array_precio[date('Y',strtotime($unidad_fecha_promesa))][(int)date('m',strtotime($unidad_fecha_promesa))] += (int)$value_unidad->precio_uf;
                                }else{
                                    $acum_precio_promesa_anteriores+=(int)$value_unidad->precio_uf;
                                }
                                $unidades_promesas_acum_todas++;
                            }else{
                                if(date('Y',strtotime($unidad_fecha_promesa))==$request->ano){
                                    if(!isset($array_meses[date('Y',strtotime($unidad_fecha_promesa))])){
                                        $array_meses[date('Y',strtotime($unidad_fecha_promesa))] = array();
                                        for ($m=1; $m <= 12; $m++) {
                                            if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y') && $m > date('m')){
                                                $array_precio;
                                            }else{
                                                //$array_meses[date('Y',strtotime($unidad_fecha_promesa))][$m]=0;
                                                $array_precio[date('Y',strtotime($unidad_fecha_promesa))][$m]=0;
                                            }  
                                        }
                                    }
                                    $array_precio[date('Y',strtotime($unidad_fecha_promesa))][(int)date('m',strtotime($unidad_fecha_promesa))] += (int)$value_unidad->precio_uf;
                                }else{
                                    $acum_precio_promesa_anteriores+=(int)$value_unidad->precio_uf;
                                }
                            }
                            if(date('Y',strtotime($unidad_fecha_promesa))==$request->ano){
                                $total_promesas_precio_uf = (int)$total_promesas_precio_uf + (int)$value_unidad->precio_uf;
                            }
                        }
                        



                        if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                            $total_precio_uf_principales += (float)$value_unidad->precio_uf;
                            $unidades_acum++;
                        }else{
                            $total_precio_uf_secundarias += (float)$value_unidad->precio_uf;
                            $unidades_acum_secund++;
                        }
                    }
                    $promesas_periodo = array();
                    $precios_periodo = array();
                    //$precios_periodo_escritura = array();
                    for($i=1;$i<=12;$i++){
                        if(isset($array_meses[$request->ano][$i])){
                            $promesas_periodo[] = $array_meses[$request->ano][$i];
                            $precios_periodo[] = $array_precio[$request->ano][$i];
                        }else{
                            $promesas_periodo[] = 0;
                            $precios_periodo[] = 0;
                        }
                    }
                }

                $todas_unidades_cant_princ_secun = $unidades_acum + $unidades_acum_secund;
                $total_uf_unidades_cant_princ_secun = $total_precio_uf_principales + $total_precio_uf_secundarias;
                if($unidades_acum == 0){
                    $presupuesto_mes_uf=0;
                }else{
                    $presupuesto_mes_uf = round( (($total_precio_minimo_inmobiliaria_uf / $unidades_acum) * (int)$value_proyecto->proyeccion_meses),0);
                }
                

                // inicio venta
                $inicio_venta = !is_null($value_proyecto->inicio_venta)?$value_proyecto->inicio_venta:'0000-00-00';
                // presupuesto_acumulado
                $dateDifference_str = abs(strtotime(date("Y-m-d")) - strtotime($inicio_venta));
                $meses_desde_inicio = floor(($dateDifference_str) / (30 * 60 * 60 * 24));
                if($unidades_acum==0){
                    $presupuesto_acumulado=0;
                }else{
                    $presupuesto_acumulado = round(( (($total_precio_minimo_inmobiliaria_uf / $unidades_acum) * (int)$value_proyecto->proyeccion_meses) * (int)$meses_desde_inicio), 2);
                }


               

                // METAS POR MES PROYECTO      
                $acum_presupuesto_promesa_ = array(0,0,0,0,0,0,0,0,0,0,0,0);
                $acum_presupuesto_mes_ = array(0,0,0,0,0,0,0,0,0,0,0,0);
                for($i_ = 0; $i_ <12; $i_++)
                {                    
                    $mes_n = $i_+1;
                    $filtro_p_metas_mes = array();
                    $filtro_p_metas_mes[] = array('id_proyecto',$value_proyecto->id);
                    $filtro_p_metas_mes[] = array('ano',$request->ano);
                    $filtro_p_metas_mes[] = array('mes',$mes_n);
                    $filtro_p_metas_mes[] = array('estado',1);
                    $presupuesto_promesa_mes = ProyectoMeta::where($filtro_p_metas_mes)->sum('cantidad');    

                    $acum_presupuesto_promesa[$i_]+=(int)$presupuesto_promesa_mes;
                    $acum_presupuesto_promesa_[$i_]=(int)$presupuesto_promesa_mes;
                    $acum_presupuesto_mes_[$i_]= round( (($total_precio_minimo_inmobiliaria_uf / $unidades_acum) * (int)$presupuesto_promesa_mes) , 0);
                }
                // FIN METAS POR MES PROYECTO
                //var_dump($acum_presupuesto_promesa);

                 //PRESUPUESTO PROMESAS AÑO                               
                 $presupuesto_promesa_ano += array_sum($acum_presupuesto_promesa_);                          
                 // FIN PRESUPUESTO PROMESAS AÑO

                 

                $presupuesto_proyectos[] = array('id_proyecto'=>$value_proyecto->id, 
                                                 'id_empresa'=>$value_proyecto->id_empresa,
                                                 'nombre_proyecto'=>$value_proyecto->nombre, 
                                                 'presupuesto_mes'=>array_sum($acum_presupuesto_promesa_), 
                                                 'presupuesto_mes_unidad'=>$acum_presupuesto_promesa_, 
                                                 'disponibles'=>$unidades_disponibles_acum,
                                                 'promesados'=>$unidades_promesas_acum,
                                                 'promesados_todas'=>$unidades_promesas_acum_todas,
                                                 'unidades_total'=>$unidades_acum,
                                                 'unidades_total_princ_secun'=>$todas_unidades_cant_princ_secun,
                                                 'total_uf_unidades_cant_princ_secun'=>$total_uf_unidades_cant_princ_secun,
                                                 'total_promesas_precio_uf'=>$total_promesas_precio_uf,
                                                 'total_escrituras_precio_uf'=>$total_escrituras_precio_uf,
                                                 'total_precio_uf'=>$total_precio_uf,
                                                 'total_precio_minimo_inmobiliaria_uf'=>$total_precio_minimo_inmobiliaria_uf,
                                                 'precios_periodo'=>$precios_periodo,
                                                 //'precios_periodo_escritura'=>$precios_periodo_escritura,
                                                 'presupuesto_mes_uf'=>$presupuesto_mes_uf,
                                                 'presupuesto_por_mes_uf' => $acum_presupuesto_mes_,
                                                 'presupuesto_por_mes_uf_total' => array_sum($acum_presupuesto_mes_),
                                                 'meses_desde_inicio'=>$meses_desde_inicio,
                                                 'presupuesto_acumulado_total'=>$presupuesto_acumulado,
                                                 //'acum_precio_escritura_anteriores'=>$acum_precio_escritura_anteriores,
                                                 'acum_precio_promesa_anteriores'=>$acum_precio_promesa_anteriores,
                                                 'promesas_periodo'=>$promesas_periodo);

            }

            $datos['presupuesto_promesa_ano']=$presupuesto_promesa_ano;
            $datos['presupuesto_proyectos']=$presupuesto_proyectos;

            //* METAS *
            //$datos['metas_meses']=array($acum_presupuesto_promesa,$acum_presupuesto_promesa,$acum_presupuesto_promesa,$acum_presupuesto_promesa,$acum_presupuesto_promesa,$acum_presupuesto_promesa,$acum_presupuesto_promesa,$acum_presupuesto_promesa,$acum_presupuesto_promesa,$acum_presupuesto_promesa,$acum_presupuesto_promesa,$acum_presupuesto_promesa); 
            $datos['metas_meses'] = $acum_presupuesto_promesa;
            //$presupuesto_promesa_ano = round((($acum_presupuesto_promesa) * 12),0);
            


            //DSESTIMIENTOS
            $desestimientos = Desestimiento::whereIn('desestimiento.id_empresa', $filtro_proyecto2)
                                            ->whereYear('desestimiento.fecha_ingreso', '=', $request->ano)
                                            ->get();
            $datos['desestimientos'] = $desestimientos;


            //*************************************************************************************************
            //meses para agotar stock
            $ano_ini = date("Y",strtotime(date("d-m-Y")."- 4 month"));
            $mes_ini = date("m",strtotime(date("d-m-Y")."- 4 month"));
            $fecha_ini = $ano_ini.'-'.$mes_ini.'-01';

            $fecha_fin = date("Y-m-t",strtotime(date("d-m-Y")."- 1 month"));

            $datos['fecha_fin'] = $fecha_fin;
            $datos['fecha_ini'] = $fecha_ini;
            $filtro_unidad_as = array();
            $filtro_unidad_as[] = array('unidad.estado',1);
            $filtro_unidad_as[] = array('proyecto.estado',1);

            $filtro_unidad_as_tipo = array('Departamento','Local','LOCAL');
            
            $unidades_as = Unidad::where($filtro_unidad_as)
                                ->with('estado_unidad')
                                ->with('proyecto')
                                ->join('proyecto', 'proyecto.id', '=', 'unidad.id_proyecto')
                                ->whereIn('proyecto.id_empresa', $filtro_proyecto2)
                                ->whereIn('unidad.estado_unidad', array(3,4))
                                ->where('unidad.fecha_promesa', '>=', $fecha_ini)
                                ->where('unidad.fecha_promesa', '<=', $fecha_fin)
                                ->whereIn('unidad.tipo', $filtro_unidad_as_tipo)
                                ->get();
                                //->toSql();
            $datos['velocidad_vta_promedio_3'] = $unidades_as->count()/3;
            //if($unidades_as->count()){}
            //*************************************************************************************************

            
            $filtro_unidad = array();
            $filtro_unidad[] = array('unidad.estado',1);
            $filtro_unidad[] = array('proyecto.estado',1);
            
            $unidades = Unidad::where($filtro_unidad)
                                ->with('estado_unidad')
                                ->with('proyecto')
                                ->join('proyecto', 'proyecto.id', '=', 'unidad.id_proyecto')
                                ->whereIn('proyecto.id_empresa', $filtro_proyecto2)
                                ->whereIn('unidad.estado_unidad', array(3,4))
                                ->whereYear('unidad.fecha_promesa', '=', $request->ano)
                                ->get();

            //if($unidades->count()){
                $datos['estado'] = 1;
                
                $total_depto_promesas = 0;
                $array_meses = array();
                $array_anos = array();

                $array_meses[date("Y")] = array(0,0,0,0,0,0,0,0,0,0,0,0,0);

                foreach($unidades as $key_unidad => $value_unidad){
                    if(($value_unidad->tipo=='Departamento') || ($value_unidad->tipo=='Local') || ($value_unidad->tipo=='LOCAL')){
                        $unidad_fecha_promesa = $value_unidad->fecha_promesa;

                        if(date('Y',strtotime($unidad_fecha_promesa))==$request->ano){
                            $total_depto_promesas++;
                            if(!isset($array_meses[date('Y',strtotime($unidad_fecha_promesa))])){
                                $array_meses[date('Y',strtotime($unidad_fecha_promesa))] = array();
                                $array_anos[] = (int)date('Y',strtotime($unidad_fecha_promesa));
                                for ($m=1; $m <= 12; $m++) {
                                    if(date('Y',strtotime($unidad_fecha_promesa)) == date('Y') && $m > date('m')) $array_meses;
                                    else $array_meses[date('Y',strtotime($unidad_fecha_promesa))][$m]=0;
                                }
                            }
                            $array_meses[date('Y',strtotime($unidad_fecha_promesa))][(int)date('m',strtotime($unidad_fecha_promesa))]++;
                        }
                    }
                }
                $promesas_periodo=array();
                for($i=1;$i<=12;$i++){
                    if(isset($array_meses[$request->ano][$i])){
                        $promesas_periodo[] = $array_meses[$request->ano][$i];
                    }else{
                        $promesas_periodo[] = 0;
                    }
                }
                $datos['promesas_periodo'] = $promesas_periodo;  
                $datos['total_depto_promesas']=$total_depto_promesas;
                /*
            }else{
                $datos['estado'] = 0;
                $datos['msg'] = 'Unidades no encontradas';   
            }
            */
            $datos['unidades'] = $unidades;
            
        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos Requeridos';
            $datos['error'] = $error;
            $datos['request'] = $request->all();
        }
        return response($datos)->header('Content-Type', 'application/json');
    }
}
