<?php

namespace App\Http\Controllers;

// Asegúrate de que Composer esté cargando automáticamente las clases
require 'vendor/autoload.php';

use App\Archivo;
use Illuminate\Http\Request;

use App\Http\Requests;
use Illuminate\Routing\Controller;
use App\Unidad;
use App\EstadoUnidad;
use App\UnidadAsignada;
use App\Proyecto;
use App\Reserva;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
// Usar las clases de PhpSpreadsheet
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class UnidadController extends Controller{
    static public function verRegistros(Request $request){
        $datos = array();
        $filtros = array();
        
        if(!empty($request->id))
            $filtro[] = array('id',$request->id);
        if(!empty($request->id_proyecto))
            $filtro[] = array('id_proyecto',$request->id_proyecto);
        if(!empty($request->numeto_depto))
            $filtro[] = array('numeto_depto','like','%'.$request->numeto_depto.'%');
        if(!empty($request->tipologia))
            $filtro[] = array('tipologia','like','%'.$request->tipologia.'%');
        if(!empty($request->numero_bod))
            $filtro[] = array('numero_bod','like','%'.$request->numero_bod.'%');
        if(!empty($request->numero_estac))
            $filtro[] = array('numero_estac','like','%'.$request->numero_estac.'%');
        if(!empty($request->nombre_cliente))
            $filtro[] = array('nombre_cliente','like','%'.$request->nombre_cliente.'%');
        if(!empty($request->precio_uf))
            $filtro[] = array('precio_uf',$request->precio_uf);
        if(!empty($request->uf_mt2))
            $filtro[] = array('uf_mt2',$request->uf_mt2);
        if(!empty($request->abono_fecha_uf))
            $filtro[] = array('abono_fecha_uf',$request->abono_fecha_uf);
        if(!empty($request->abono_cuenta_corriente_uf))
            $filtro[] = array('abono_cuenta_corriente_uf',$request->abono_cuenta_corriente_uf);
        if(!empty($request->contra_oferta_uf))
            $filtro[] = array('contra_oferta_uf',$request->contra_oferta_uf);
        if(!empty($request->contra_promesa_uf))
            $filtro[] = array('contra_promesa_uf',$request->contra_promesa_uf);
        if(!empty($request->cuota_cheque_uf))
            $filtro[] = array('cuota_cheque_uf',$request->cuota_cheque_uf);
        if(!empty($request->cuota_uf))
            $filtro[] = array('cuota_uf',$request->cuota_uf);
        if(!empty($request->ahorro_uf))
            $filtro[] = array('ahorro_uf',$request->ahorro_uf);
        if(!empty($request->subsidio_uf))
            $filtro[] = array('subsidio_uf',$request->subsidio_uf);
        if(!empty($request->directo_escritura_uf))
            $filtro[] = array('directo_escritura_uf',$request->directo_escritura_uf);
        if(!empty($request->credito_uf))
            $filtro[] = array('credito_uf',$request->credito_uf);
        if(!empty($request->pago_credito_hip_uf))
            $filtro[] = array('pago_credito_hip_uf',$request->pago_credito_hip_uf);
        if(!empty($request->fecha_reserva))
            $filtro[] = array('fecha_reserva',$request->fecha_reserva);
        if(!empty($request->fecha_promesa))
            $filtro[] = array('fecha_promesa',$request->fecha_promesa);
        if(!empty($request->fecha_vencimineto_promesa))
            $filtro[] = array('fecha_vencimineto_promesa',$request->fecha_vencimineto_promesa);
        if(!empty($request->fecha_escritura))
            $filtro[] = array('fecha_escritura',$request->fecha_escritura);
        if(!empty($request->fecha_entrega))
            $filtro[] = array('fecha_entrega',$request->fecha_entrega);
        if(!empty($request->estado_unidad))
            $filtro[] = array('estado_unidad',$request->estado_unidad);
        if(!empty($request->estado))
            $filtro[] = array('estado',$request->estado);


        
        $cant_reg = Unidad::where($filtro)->count();

        if($cant_reg >0){
            $datos['estado'] = 1;
            $datos['cantidad_registros'] = $cant_reg;
            //$datos['filtros'] = $filtros;
            $datos['request'] = $request->all();

            $registros = Unidad::where($filtro)
                                                    ->with('proyecto')
                                                    ->with('estado_unidad')
                                                    ->orderBy('id')
                                                    ->get();
            foreach ($registros as $key => $value) 
            {
                if(strlen($value->numeto_depto) == 4)
                {
                    $piso_actual = substr($value->numeto_depto, 0, 2);
                    $numero_actual = substr($value->numeto_depto, 2, 4);
                }
                else if(strlen($value->numeto_depto) == 3)
                {
                    $piso_actual = substr($value->numeto_depto, 0, 1);
                    $numero_actual = substr($value->numeto_depto, 1, 3);
                }
                else if(strlen($value->numeto_depto) == 2)
                {
                    $piso_actual = 0;
                    $numero_actual = $value->numeto_depto;
                }
                else if(strlen($value->numeto_depto) == 1)
                {
                    $piso_actual = 0;
                    $numero_actual = $value->numeto_depto;
                }

                $registros[$key]['piso'] = (int)$piso_actual;
                $registros[$key]['numero'] = (int)$numero_actual;
                
            }
                                

            foreach($registros as $key2 => $value2)
            {
                $fil = array();
                $fil[] = array('estado', 1);
                $fil[] = array('id_unidad', $value2->id);
                $unidades_asignadas = UnidadAsignada::with('usuario')->where($fil)->get();
                $value2->brokers = $unidades_asignadas;
            }
                     
            $datos['registros'] = $registros;

        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Sin registros';
            $datos['request'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }
    public function verRegistro(Request $request){

        $datos = array();
        $filtro = array();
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
            $filtro[] = array('id',$request->id);
        if(!empty($request->id_proyecto))
            $filtro[] = array('id_proyecto',$request->id_proyecto);
        if(!empty($request->numeto_depto))
            $filtro[] = array('numeto_depto','like','%'.$request->numeto_depto.'%');
        if(!empty($request->tipologia))
            $filtro[] = array('tipologia','like','%'.$request->tipologia.'%');
        if(!empty($request->numero_bod))
            $filtro[] = array('numero_bod','like','%'.$request->numero_bod.'%');
        if(!empty($request->numero_estac))
            $filtro[] = array('numero_estac','like','%'.$request->numero_estac.'%');
        if(!empty($request->nombre_cliente))
            $filtro[] = array('nombre_cliente','like','%'.$request->nombre_cliente.'%');
        if(!empty($request->precio_uf))
            $filtro[] = array('precio_uf',$request->precio_uf);
        if(!empty($request->uf_mt2))
            $filtro[] = array('uf_mt2',$request->uf_mt2);
        if(!empty($request->abono_fecha_uf))
            $filtro[] = array('abono_fecha_uf',$request->abono_fecha_uf);
        if(!empty($request->abono_cuenta_corriente_uf))
            $filtro[] = array('abono_cuenta_corriente_uf',$request->abono_cuenta_corriente_uf);
        if(!empty($request->contra_oferta_uf))
            $filtro[] = array('contra_oferta_uf',$request->contra_oferta_uf);
        if(!empty($request->contra_promesa_uf))
            $filtro[] = array('contra_promesa_uf',$request->contra_promesa_uf);
        if(!empty($request->cuota_cheque_uf))
            $filtro[] = array('cuota_cheque_uf',$request->cuota_cheque_uf);
        if(!empty($request->cuota_uf))
            $filtro[] = array('cuota_uf',$request->cuota_uf);
        if(!empty($request->ahorro_uf))
            $filtro[] = array('ahorro_uf',$request->ahorro_uf);
        if(!empty($request->subsidio_uf))
            $filtro[] = array('subsidio_uf',$request->subsidio_uf);
        if(!empty($request->directo_escritura_uf))
            $filtro[] = array('directo_escritura_uf',$request->directo_escritura_uf);
        if(!empty($request->credito_uf))
            $filtro[] = array('credito_uf',$request->credito_uf);
        if(!empty($request->pago_credito_hip_uf))
            $filtro[] = array('pago_credito_hip_uf',$request->pago_credito_hip_uf);
        if(!empty($request->fecha_reserva))
            $filtro[] = array('fecha_reserva',$request->fecha_reserva);
        if(!empty($request->fecha_promesa))
            $filtro[] = array('fecha_promesa',$request->fecha_promesa);
        if(!empty($request->fecha_vencimineto_promesa))
            $filtro[] = array('fecha_vencimineto_promesa',$request->fecha_vencimineto_promesa);
        if(!empty($request->fecha_escritura))
            $filtro[] = array('fecha_escritura',$request->fecha_escritura);
        if(!empty($request->fecha_entrega))
            $filtro[] = array('fecha_entrega',$request->fecha_entrega);
        if(!empty($request->estado_unidad))
            $filtro[] = array('estado_unidad',$request->estado_unidad);
        if(!empty($request->estado))
            $filtro[] = array('estado',$request->estado);


        if($campos_requeridos==0)
        {

            $cant_reg = Unidad::where($filtro)->count();

            if($cant_reg >0){

                // Generamos la consulta
                $registros = Unidad::where($filtro)
                                    ->with('proyecto')
                                    ->with('estado_unidad')
                                    ->with('detalle_reserva')
                                    ->find($request->id);

                if($registros->count()){
                    if($registros->id_negocio!=''){
                        $filtro2 = array();
                        $filtro2[] = array('id_negocio',$registros->id_negocio);
                        $filtro2[] = array('id_proyecto',$registros->id_proyecto);
                        $unidades = Unidad::where($filtro2)->with('estado_unidad')->get();
                    }else{
                        $unidades = array();
                    }

                    if($registros->detalle_reserva){
                        $res = Reserva::where('id_reserva', $registros->detalle_reserva->id_reserva)
                                            ->with('usuario')
                                            ->with('proyecto')
                                            ->with(['detalleReserva' => function ($query) {
                                                    $query->orderBy('precio_detalle_reserva', 'DESC'); // o cualquier campo que quieras ordenar
                                                }])
                                            ->with('reservaPromocion')
                                            ->get();

                        $registros->reserva = $res;
                    }

                    $datos['estado'] = 1;
                    $datos['registros'] = $registros;
                    $datos['negocio'] = $unidades;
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
    public function ingresar(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        $unidad = new Unidad();

        if(empty($request->id_proyecto)){
            $error['id_proyecto'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if(empty($request->numeto_depto)||trim($request->numeto_depto)==''){
            $error['numeto_depto'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if($campos_requeridos==0){
            $unidad->id_urmeneta                = $request->id_urmeneta;
            $unidad->id_mobysuite               = $request->id_mobysuite;
            $unidad->id_proyecto                = $request->id_proyecto;
            $unidad->numeto_depto               = $request->numeto_depto;
            $unidad->tipologia                  = $request->tipologia;
            $unidad->tipo                       = $request->tipo;
            // $unidad->nombre_cliente             = $request->nombre_cliente;
            // $unidad->mail_cliente               = $request->mail_cliente;
            // $unidad->telefono_cliente           = $request->telefono_cliente;
            // $unidad->id_negocio                 = $request->id_negocio;
            $unidad->precio_uf                  = $request->precio_minimo_inmobiliaria;
            //$unidad->precio_uf_simu             = $request->precio_uf_simu;
            //$unidad->precio_uf_sin_dscto        = $request->precio_uf_sin_dscto;
            $unidad->uf_mt2                     = $request->uf_mt2;
            // $unidad->vta_financ_24d             = $request->vta_financ_24d;
            $unidad->precio_minimo_inmobiliaria = $request->precio_minimo_inmobiliaria;
            //$unidad->precio_lista_original      = $request->precio_lista_original;
            $unidad->precio_inmobiliaria        = $request->precio_inmobiliaria;
            $unidad->precio_lista               = $request->precio_lista;
            $unidad->precio_broker              = $request->precio_broker;
            $unidad->estado_texto               = $request->estado_texto;
            $unidad->piso                       = $request->piso;
            $unidad->dormitorio                 = $request->dormitorio;
            $unidad->bano                       = $request->bano;
            $unidad->orientacion                = $request->orientacion;
            $unidad->sup_interio                = $request->sup_interio;
            $unidad->sup_terraza                = $request->sup_terraza;
            $unidad->sup_jardin                 = $request->sup_jardin;
            $unidad->sup_azotea                 = $request->sup_azotea;
            $unidad->sup_util                   = $request->sup_util;
            $unidad->sup_loggia                 = $request->sup_loggia;
            $unidad->sup_total                  = $request->sup_total;
            $unidad->fecha_reserva              = $request->fecha_reserva;
            $unidad->fecha_promesa              = $request->fecha_promesa;
            $unidad->fecha_escritura            = $request->fecha_escritura;
            $unidad->estado_unidad              = $request->estado_unidad;
            $unidad->bloqueo_sincro             = $request->bloqueo_sincro;
            $unidad->estado_nuevo               = 1;
            $unidad->estado_sincro              = 1;
            $unidad->estado                     = 0;

            if($unidad->save()){
                $datos['estado'] = 1;
                $datos['msg'] = 'Registros Creado';
                $datos['request_data'] = $request->all();
                $datos['id'] = $unidad->id;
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
            $filtros[] = array('id', $request->id);
            $cant_reg = Unidad::where($filtros)->count();
            if($cant_reg>0){
                $unidad = Unidad::find($request->id);
                $unidad->estado = $request->estado;
                if($unidad->save()){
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
    public function estadoBloq(Request $request){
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
            $filtros[] = array('id', $request->id);
            $cant_reg = Unidad::where($filtros)->count();
            if($cant_reg>0){
                $unidad = Unidad::find($request->id);
                $unidad->bloqueo_sincro = $request->estado;
                if($unidad->save()){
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
    public function estadoBloqMasivo(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR DATOS */
        if($request->unidades==null){
            $error['id_unidad'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        if($campos_requeridos==0){

            $affected = Unidad::whereIn('id', $request->unidades)
                                    ->update([
                                            'bloqueo_sincro' => $request->estado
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
    public function estadoUnidad(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR DATOS */
        if(empty($request->id)||(int)$request->id==0){
            $error['id'] = 'Campo requerido';
            $campos_requeridos = 1;
        }
        if($request->estado_unidad==null){
            $error['estado_unidad'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        if($campos_requeridos==0){

            $filtros[] = array('id', $request->id);
            $cant_reg = Unidad::where($filtros)->count();
            if($cant_reg>0){
                $unidad = Unidad::find($request->id);
                $unidad->estado_unidad = $request->estado_unidad;

                if($unidad->save()){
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
    public function cambiarPrecioMinInmobiliario(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR DATOS */
        if((int)$request->id==0){
            $error['id'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        if($campos_requeridos==0){

            $filtros[] = array('id', $request->id);
            $cant_reg = Unidad::where($filtros)->count();
            if($cant_reg>0){
                $unidad = Unidad::find($request->id);
                if(!empty($request->precio_minimo_inmobiliaria)){
                    $unidad->precio_minimo_inmobiliaria = $request->precio_minimo_inmobiliaria;
                    if(($unidad->estado_unidad==1)||($unidad->estado_unidad==9)){
                        $unidad->precio_uf = $request->precio_minimo_inmobiliaria;
                    }
                }
                //$unidad->bloqueo_sincro = 1;


                if($unidad->save()){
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
            $cant_reg = Unidad::where($filtros)->count();
            if($cant_reg>0){
                $registro = Unidad::find($request->id);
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
        if(empty($request->id)||(int)$request->id==0){
            $error['id'] = 'Campo requerido';
            $campos_requeridos = 1;
        }
        if(empty($request->numeto_depto)||trim($request->numeto_depto)==''){
            $error['numeto_depto'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        /* FIN - VALIDACION CAMPOS */

        if($campos_requeridos==0){

            $filtros[] = array('id', $request->id);
            $cant_reg = Unidad::where($filtros)->count();
            if($cant_reg>0){
                $registro = Unidad::find($request->id);

                $registro->id_urmeneta                = $request->id_urmeneta;
                $registro->id_mobysuite               = $request->id_mobysuite;
                $registro->id_proyecto                = $request->id_proyecto;
                $registro->numeto_depto               = $request->numeto_depto;
                $registro->tipologia                  = $request->tipologia;
                $registro->tipo                       = $request->tipo;
                $registro->nombre_cliente             = $request->nombre_cliente;
                $registro->mail_cliente               = $request->mail_cliente;
                $registro->telefono_cliente           = $request->telefono_cliente;
                $registro->id_negocio                 = $request->id_negocio;
                // $registro->precio_uf                  = $request->precio_uf;
                //$registro->precio_uf_simu             = $request->precio_uf_simu;
                //$registro->precio_uf_sin_dscto        = $request->precio_uf_sin_dscto;
                $registro->uf_mt2                     = $request->uf_mt2;
                // $registro->vta_financ_24d             = $request->vta_financ_24d;
                $registro->precio_minimo_inmobiliaria = $request->precio_minimo_inmobiliaria;
                //$registro->precio_lista_original      = $request->precio_lista_original;
                $registro->precio_inmobiliaria        = $request->precio_inmobiliaria;
                $registro->precio_lista               = $request->precio_lista;
                $registro->precio_broker              = $request->precio_broker;
                $registro->estado_texto               = $request->estado_texto;
                $registro->piso                       = $request->piso;
                $registro->dormitorio                 = $request->dormitorio;
                $registro->bano                       = $request->bano;
                $registro->orientacion                = $request->orientacion;
                $registro->sup_interio                = $request->sup_interio;
                $registro->sup_terraza                = $request->sup_terraza;
                $registro->sup_jardin                 = $request->sup_jardin;
                $registro->sup_azotea                 = $request->sup_azotea;
                $registro->sup_util                   = $request->sup_util;
                $registro->sup_loggia                 = $request->sup_loggia;
                $registro->sup_total                  = $request->sup_total;
                $registro->fecha_reserva              = $request->fecha_reserva;
                $registro->fecha_promesa              = $request->fecha_promesa;
                $registro->fecha_escritura            = $request->fecha_escritura;
                $registro->estado_unidad              = $request->estado_unidad;
                $registro->estado_nuevo               = $request->estado_nuevo;
                $registro->estado_sincro              = $request->estado_sincro;
                $registro->bloqueo_sincro             = $request->bloqueo_sincro;
                //$registro->estado                     = $request->estado;
                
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
    public function verRegistrosAdmin(Request $request){
        $datos = array();
        $filtro = array();
        $filtro2 = array();
        $registros = array();

        if(!empty($request->id))
            $filtro[] = array('id',$request->id);
       
        if(!empty($request->buscador)){
            $filtro[] = array('id','like','%'.$request->buscador.'%');
            $filtro2[] = array('numeto_depto','like','%'.$request->buscador.'%');
        }
        if(!empty($request->id_proyecto)){
            $filtro[] = array('id_proyecto',$request->id_proyecto);
            $filtro2[] = array('id_proyecto',$request->id_proyecto);
        }
        if(!empty($request->tipo)){
            $filtro[] = array('tipo',$request->tipo);
            $filtro2[] = array('tipo',$request->tipo);
        }
        if(!empty($request->tipologia)){
            $filtro[] = array('tipologia','like','%'.$request->tipologia.'%');
            $filtro2[] = array('tipologia','like','%'.$request->tipologia.'%');
        }
        if(!empty($request->numeto_depto))
            $filtro[] = array('numeto_depto','like','%'.$request->numeto_depto.'%');
        if(!empty($request->numero_bod))
            $filtro[] = array('numero_bod','like','%'.$request->numero_bod.'%');
        if(!empty($request->numero_estac))
            $filtro[] = array('numero_estac','like','%'.$request->numero_estac.'%');
        if(!empty($request->nombre_cliente))
            $filtro[] = array('nombre_cliente','like','%'.$request->nombre_cliente.'%');
        if(!empty($request->precio_uf))
            $filtro[] = array('precio_uf',$request->precio_uf);
        if(!empty($request->uf_mt2))
            $filtro[] = array('uf_mt2',$request->uf_mt2);
        if(!empty($request->abono_fecha_uf))
            $filtro[] = array('abono_fecha_uf',$request->abono_fecha_uf);
        if(!empty($request->abono_cuenta_corriente_uf))
            $filtro[] = array('abono_cuenta_corriente_uf',$request->abono_cuenta_corriente_uf);
        if(!empty($request->contra_oferta_uf))
            $filtro[] = array('contra_oferta_uf',$request->contra_oferta_uf);
        if(!empty($request->contra_promesa_uf))
            $filtro[] = array('contra_promesa_uf',$request->contra_promesa_uf);
        if(!empty($request->cuota_cheque_uf))
            $filtro[] = array('cuota_cheque_uf',$request->cuota_cheque_uf);
        if(!empty($request->cuota_uf))
            $filtro[] = array('cuota_uf',$request->cuota_uf);
        if(!empty($request->ahorro_uf))
            $filtro[] = array('ahorro_uf',$request->ahorro_uf);
        if(!empty($request->subsidio_uf))
            $filtro[] = array('subsidio_uf',$request->subsidio_uf);
        if(!empty($request->directo_escritura_uf))
            $filtro[] = array('directo_escritura_uf',$request->directo_escritura_uf);
        if(!empty($request->credito_uf))
            $filtro[] = array('credito_uf',$request->credito_uf);
        if(!empty($request->pago_credito_hip_uf))
            $filtro[] = array('pago_credito_hip_uf',$request->pago_credito_hip_uf);
        if(!empty($request->fecha_reserva))
            $filtro[] = array('fecha_reserva',$request->fecha_reserva);
        if(!empty($request->fecha_promesa))
            $filtro[] = array('fecha_promesa',$request->fecha_promesa);
        if(!empty($request->fecha_vencimineto_promesa))
            $filtro[] = array('fecha_vencimineto_promesa',$request->fecha_vencimineto_promesa);
        if(!empty($request->fecha_escritura))
            $filtro[] = array('fecha_escritura',$request->fecha_escritura);
        if(!empty($request->fecha_entrega))
            $filtro[] = array('fecha_entrega',$request->fecha_entrega);
        if(!empty($request->estado_unidad)){
            $filtro[] = array('estado_unidad',$request->estado_unidad);
            $filtro2[] = array('estado_unidad',$request->estado_unidad);
        }
        if(!empty($request->estado))
            $filtro[] = array('estado',$request->estado);


        if(count($filtro2)>0){
            $cant_reg = Unidad::where($filtro)->orWhere($filtro2)->count();
        }else{
            $cant_reg = Unidad::where($filtro)->count();
        }

        if($cant_reg >0){
            $datos['estado'] = 1;
            $datos['cantidad_registros'] = $cant_reg;
            //$datos['filtros'] = $filtros;
            $datos['request'] = $request->all();

            if($request->id_usuario!=''){
                if(!empty($request->id_usuario))
                $filtro[] = array('unidad_asignada.id_usuario',$request->id_usuario);
                $filtro[] = array('unidad_asignada.estado',1);

                $filtro2[] = array('unidad_asignada.id_usuario',$request->id_usuario);
                $filtro2[] = array('unidad_asignada.estado',1);

                if(count($filtro2)>0){
                    $registros = Unidad::where($filtro)->orWhere($filtro2)
                                    ->join('unidad_asignada','unidad.id','=','unidad_asignada.id_unidad')
                                    ->join('usuario','usuario.id','=','unidad_asignada.id_usuario')                                
                                    ->with('proyecto')
                                    ->with('estado_unidad')
                                    ->with('broker')
                                    ->orderBy('unidad.id')
                                    ->get(); 
                }else{
                    $registros = Unidad::where($filtro)
                                    ->join('unidad_asignada','unidad.id','=','unidad_asignada.id_unidad')
                                    ->join('usuario','usuario.id','=','unidad_asignada.id_usuario')                                
                                    ->with('proyecto')
                                    ->with('estado_unidad')
                                    ->with('broker')
                                    ->orderBy('unidad.id')
                                    ->get();
                }   
                
                
            }else{                
                if(count($filtro2)>0){
                    $registros = Unidad::where($filtro)->orWhere($filtro2)
                                    ->with('proyecto')
                                    ->with('estado_unidad')
                                    ->with('broker')
                                    ->orderBy('unidad.id')
                                    ->get();     
                }else{
                    $registros = Unidad::where($filtro)
                                    ->with('proyecto')
                                    ->with('estado_unidad')
                                    ->with('broker')
                                    ->orderBy('unidad.id')
                                    ->get(); 
                } 
            }

            
            $unidades_asignadas = UnidadAsignada::with('usuario')->where('estado',1)->get();                    

            foreach($registros as $key2 => $value2){
                 $lista_usuarios = $this->listaUsuarioAsignados($value2->id,$unidades_asignadas);
                 $value2->brokers = $lista_usuarios;
            }
            
                                
            $datos['registros'] = $registros;
        }else{
            $datos['registros'] = $registros;
            $datos['estado'] = 0;
            $datos['msg'] = 'Sin registros';
            $datos['request'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }

    public function listaUsuarioAsignados($id_unidad,$data){

        $lista = [];
        foreach($data as $key => $value)
        {
            if($value->id_unidad == $id_unidad)
            $lista[] = $value->usuario;
        }   

        return $lista;
    }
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
            for($i=0;$i<count($request->unidades);$i++){
                $filtros=[];
                $filtros[] = array('id', $request->unidades[$i]);
                $cant_reg = Unidad::where($filtros)->count();
                if($cant_reg>0){
                    $unidad = Unidad::find($request->unidades[$i]);
                    $unidad->id_usuario = $request->id_broker;
                    $unidad->save();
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
    public function verTipos(Request $request){
        $datos = array();
        $filtro = array();

        if(!empty($request->id_proyecto)){
            $filtro[] = array('id_proyecto', $request->id_proyecto);
        }

        if(count($filtro)>0){
            $cant_reg = Unidad::where($filtro)->count();
        }else{
            $cant_reg = Unidad::count();
        }
        
        if($cant_reg >0){
            $datos['estado'] = 1;
            $datos['cantidad_registros'] = $cant_reg;
            //$datos['filtros'] = $filtros;
            $datos['request'] = $request->all();

            if(count($filtro)>0){

            $registros = Unidad::where($filtro)
                                            ->groupBy('tipo')
                                            ->orderBy('tipo')
                                            ->get(); 
            }else{
                $registros = Unidad::groupBy('tipo')
                                        ->orderBy('tipo')
                                        ->get(); 
            }    
            $datos['registros'] = $registros;

        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Sin registros';
            $datos['request'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }
    public function verTipologias(Request $request){
        $datos = array();
        $filtros = array();

        if(!empty($request->id_proyecto)){
            $filtro[] = array('id_proyecto', $request->id_proyecto);
        }
        if(!empty($request->tipo)){
            $filtro[] = array('tipo', $request->tipo);
        }
        $filtro[] = array('tipologia', '!=', null);
        $filtro[] = array('tipologia', '!=', '');

        $cant_reg = Unidad::where($filtro)->count();
        if($cant_reg >0){
            $datos['estado'] = 1;
            $datos['cantidad_registros'] = $cant_reg;
            //$datos['filtros'] = $filtros;
            $datos['request'] = $request->all();

            $registros = Unidad::where($filtro)
                                            ->groupBy('tipologia')
                                            ->orderBy('tipologia')
                                            ->get();     
            $datos['registros'] = $registros;

        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Sin registros';
            $datos['request'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }
    public function verOrientaciones(Request $request){
        $datos = array();
        $filtros = array();

        if(!empty($request->id_proyecto)){
            $filtro[] = array('id_proyecto', $request->id_proyecto);
        }
        if(!empty($request->tipologia)){
            $filtro[] = array('tipologia', $request->tipologia);
        }
        if(!empty($request->tipo)){
            $filtro[] = array('tipo', $request->tipo);
        }
        $filtro[] = array('orientacion', '!=', null);
        $filtro[] = array('orientacion', '!=', '');
        $filtro[] = array('orientacion', '!=', '0');
        $filtro[] = array('orientacion', '!=', '1');
        $filtro[] = array('orientacion', '!=', 'EMPTY');
        $filtro[] = array('orientacion', '!=', 'empty');

        $cant_reg = Unidad::where($filtro)->count();
        if($cant_reg >0){
            $datos['estado'] = 1;
            $datos['cantidad_registros'] = $cant_reg;
            //$datos['filtros'] = $filtros;
            $datos['request'] = $request->all();

            $registros = Unidad::where($filtro)
                                            ->groupBy('orientacion')
                                            ->orderBy('orientacion')
                                            ->get();     
            $datos['registros'] = $registros;

        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Sin registros';
            $datos['request'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }
    public function ajustarPrecio(Request $request){
        $datos = array();
        $error = array();
        $filtros = array();
        $campos_requeridos = 0;

        /* VALIDAR CAMPOS */
        if(empty($request->id_proyecto)||(int)$request->id_proyecto==0){
            $error['id_proyecto'] = 'Campo requerido';
            $campos_requeridos = 1;
        }
        if(empty($request->cantidad)||trim($request->cantidad)==''){
            $error['cantidad'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        /* FIN - VALIDACION CAMPOS */

        if($campos_requeridos==0){
            
            if(!empty($request->id_proyecto))
                $filtro[] = array('id_proyecto',$request->id_proyecto);
            if(!empty($request->tipo_precio))
                $filtro[] = array('tipo',$request->tipo_precio);
            if(!empty($request->tipologia))
                $filtro[] = array('tipologia',$request->tipologia);
            if(!empty($request->orientacion))
                $filtro[] = array('orientacion',$request->orientacion);
            

            $cant_reg = Unidad::where($filtro)->count();

            if($cant_reg >0){
                $datos['estado'] = 1;
                $datos['cantidad_registros'] = $cant_reg;
                $datos['request'] = $request->all();
    
                $registros = Unidad::where($filtro)->get();
                foreach ($registros as $key => $value){
                    $registro = Unidad::find($value->id);

                    switch((int)$request->categoria_precios){
                        case 1:
                            if($request->radio_accion=='1'){//aumentar
                                if($request->radio_modalidad=='1'){//porcentaje
                                    $registro->precio_uf = $registro->precio_uf + ($registro->precio_uf * ($request->cantidad/100));
                                }else{
                                    $registro->precio_uf = $registro->precio_uf + $request->cantidad;
                                }
                            }else{
                                if($request->radio_modalidad=='1'){//porcentaje
                                    $registro->precio_uf = $registro->precio_uf - ($registro->precio_uf * ($request->cantidad/100));
                                }else{
                                    $registro->precio_uf = $registro->precio_uf - $request->cantidad;
                                }
                            }
                            
                        break;
                        case 2:
                            if($request->radio_accion=='1'){//aumentar
                                if($request->radio_modalidad=='1'){//porcentaje
                                    $registro->precio_broker = $registro->precio_broker + ($registro->precio_broker * ($request->cantidad/100));
                                }else{
                                    $registro->precio_broker = $registro->precio_broker + $request->cantidad;
                                }
                            }else{
                                if($request->radio_modalidad=='1'){//porcentaje
                                    $registro->precio_broker = $registro->precio_broker - ($registro->precio_broker * ($request->cantidad/100));
                                }else{
                                    $registro->precio_broker = $registro->precio_broker - $request->cantidad;
                                }
                            }
                        break;
                        case 3:
                            if($request->radio_accion=='1'){//aumentar
                                if($request->radio_modalidad=='1'){//porcentaje
                                    $registro->precio_lista = $registro->precio_lista + ($registro->precio_lista * ($request->cantidad/100));
                                }else{
                                    $registro->precio_lista = $registro->precio_lista + $request->cantidad;
                                }
                            }else{
                                if($request->radio_modalidad=='1'){//porcentaje
                                    $registro->precio_lista = $registro->precio_lista - ($registro->precio_lista * ($request->cantidad/100));
                                }else{
                                    $registro->precio_lista = $registro->precio_lista - $request->cantidad;
                                }
                            }
                        break;
                        case 4:
                            if($request->radio_accion=='1'){//aumentar
                                if($request->radio_modalidad=='1'){//porcentaje
                                    $registro->precio_inmobiliaria = $registro->precio_inmobiliaria + ($registro->precio_inmobiliaria * ($request->cantidad/100));
                                }else{
                                    $registro->precio_inmobiliaria = $registro->precio_inmobiliaria + $request->cantidad;
                                }
                            }else{
                                if($request->radio_modalidad=='1'){//porcentaje
                                    $registro->precio_inmobiliaria = $registro->precio_inmobiliaria - ($registro->precio_inmobiliaria * ($request->cantidad/100));
                                }else{
                                    $registro->precio_inmobiliaria = $registro->precio_inmobiliaria - $request->cantidad;
                                }
                            }
                        break;
                        case 5:
                            if($request->radio_accion=='1'){//aumentar
                                if($request->radio_modalidad=='1'){//porcentaje
                                    $registro->precio_minimo_inmobiliaria = $registro->precio_minimo_inmobiliaria + ($registro->precio_minimo_inmobiliaria * ($request->cantidad/100));
                                }else{
                                    $registro->precio_minimo_inmobiliaria = $registro->precio_minimo_inmobiliaria + $request->cantidad;
                                }
                            }else{
                                if($request->radio_modalidad=='1'){//porcentaje
                                    $registro->precio_minimo_inmobiliaria = $registro->precio_minimo_inmobiliaria - ($registro->precio_minimo_inmobiliaria * ($request->cantidad/100));
                                }else{
                                    $registro->precio_minimo_inmobiliaria = $registro->precio_minimo_inmobiliaria - $request->cantidad;
                                }
                            }
                        break;
                    }

                    $registro->bloqueo_sincro = 1;
                    $registro->save();
                }
                            
                $datos['registros'] = $registros;
    
            }else{
                $datos['estado'] = 0;
                $datos['msg'] = 'Sin registros';
                $datos['request'] = $request->all();
            }
        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos obligatorios requeridos.';
            $datos['error'] = $error;
            $datos['request_data'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }

    static public function reporteBrokerUnidades(Request $request){

        if (!empty($request->id_proyecto)) $proyecto = $request->id_proyecto;
        else $proyecto = 3;

        // Crear un nuevo objeto Spreadsheet
        $spreadsheet = new Spreadsheet();

        // Obtener la hoja activa
        $sheet = $spreadsheet->getActiveSheet();

        // Establecer las cabeceras (encabezados de las columnas)
        $sheet->setCellValue('A1', 'id');
        $sheet->setCellValue('B1', 'numero_depto');
        $sheet->setCellValue('C1', 'tipo');
        $sheet->setCellValue('D1', 'tipologia');
        $sheet->setCellValue('E1', 'precio_uf');
        $sheet->setCellValue('F1', 'precio_broker');
        $sheet->setCellValue('G1', 'precio_lista');
        $sheet->setCellValue('H1', 'precio_minimo_inmobiliaria');
        $sheet->setCellValue('I1', 'precio_inmobiliaria');
        $sheet->setCellValue('J1', 'estado_texto');
        $sheet->setCellValue('K1', 'piso');
        $sheet->setCellValue('L1', 'orientacion');
        $sheet->setCellValue('M1', 'sup_interio');
        $sheet->setCellValue('N1', 'sup_terraza');
        $sheet->setCellValue('O1', 'sup_jardin');
        $sheet->setCellValue('P1', 'sup_azotea');
        $sheet->setCellValue('Q1', 'sup_util');
        $sheet->setCellValue('R1', 'sup_loggia');
        $sheet->setCellValue('S1', 'sup_total');
        $sheet->setCellValue('T1', 'fecha_reserva');

        $registros = DB::select('SELECT 
                                unidad.id,
                                unidad.numeto_depto,
                                unidad.tipo,
                                unidad.tipologia,
                                unidad.precio_uf,
                                unidad.precio_broker,
                                unidad.precio_lista,
                                unidad.precio_minimo_inmobiliaria,
                                unidad.precio_inmobiliaria,
                                unidad.estado_texto,
                                unidad.piso,
                                unidad.orientacion,
                                unidad.sup_interio,
                                unidad.sup_terraza,
                                unidad.sup_jardin,
                                unidad.sup_azotea,
                                unidad.sup_util,
                                unidad.sup_loggia,
                                unidad.sup_total,
                                unidad.fecha_reserva
                            FROM unidad 
                            WHERE unidad.id_proyecto = '. $proyecto.'
                            ORDER BY unidad.id DESC'
                        );

        $data = json_decode(json_encode($registros), true);

        // var_dump($data);
        // exit();

        // Llenar los datos en las celdas
        $row = 2; // Empezar en la segunda fila (debajo de las cabeceras)
        foreach ($data as $datum) {

            $sheet->setCellValue('A' . $row, $datum['id']);
            $sheet->setCellValue('B' . $row, $datum['numeto_depto']);
            $sheet->setCellValue('C' . $row, $datum['tipo']);
            $sheet->setCellValue('D' . $row, $datum['tipologia']);
            $sheet->setCellValue('E' . $row, $datum['precio_uf']);
            $sheet->setCellValue('F' . $row, $datum['precio_broker']);
            $sheet->setCellValue('G' . $row, $datum['precio_lista']);
            $sheet->setCellValue('H' . $row, $datum['precio_minimo_inmobiliaria']);
            $sheet->setCellValue('I' . $row, $datum['precio_inmobiliaria']);
            $sheet->setCellValue('J' . $row, $datum['estado_texto']);
            $sheet->setCellValue('K' . $row, $datum['piso']);
            $sheet->setCellValue('L' . $row, $datum['orientacion']);
            $sheet->setCellValue('M' . $row, $datum['sup_interio']);
            $sheet->setCellValue('N' . $row, $datum['sup_terraza']);
            $sheet->setCellValue('O' . $row, $datum['sup_jardin']);
            $sheet->setCellValue('P' . $row, $datum['sup_azotea']);
            $sheet->setCellValue('Q' . $row, $datum['sup_util']);
            $sheet->setCellValue('R' . $row, $datum['sup_loggia']);
            $sheet->setCellValue('S' . $row, $datum['sup_total']);
            $sheet->setCellValue('T' . $row, $datum['fecha_reserva']);
            $row++;
        }

        $filtro_proyecto=array();
        $filtro_proyecto[]=array('id', $proyecto);
        $proyecto_data = Proyecto::where($filtro_proyecto)->get();

        // var_dump($proyecto_data);
        // Nombre del archivo de salida
        $filename = 'broker_unidades_'.$proyecto_data[0]['nombre'].'.xlsx';

        // Crear un escritor de Excel (.xlsx)
        $writer = new Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
    }

    //CARGA PRECIO DESDE EXCEL
    public function cargaPreciosBroker(Request $request){

        $datos = array();
        $error = array();
        
        $campos_requeridos = 0;
        
        $cantidad_registros = 0;
        $cantidad_registros_procesados = 0;

        if(empty($request->id)||trim($request->id)==0)
        {
            $error['id'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        
        if($campos_requeridos==0)
        {

            $archivo = Archivo::find($request->id);
            if($archivo->count())
            {
                /** ACTUALIZACION DE DATOS FIJOS DE ARCHIVO */
                $path = env('EXPORT_EXCEL') . $archivo->file;
                if(file_exists($path))
                {
                    $excel = Excel::selectSheetsByIndex(0)->load($path)->calculate(false); // SELECCIONA HOJA POR INDICE //calculate desactiva calculos de hoja
                    $excel = $excel->noHeading()->all()->toArray();

                    if(count($excel))
                    {

                        /** DESACTIVAR HISTORICO PREVIO */
                        $info_registro = json_decode($archivo->info_registro);
                        foreach ($info_registro as $key => $value) {
                            if($key == 'registro_precio_broker' && $value == 'historico'){
                                $datos['update']['up_registro_precio_broker'] = $up_registro_precio_broker = Unidad::where('estado',1)->update(['estado' => '0']);
                            }
                        }


                        $cantidad_registros = count($excel)-1;

                        $archivo->cantidad_total = $cantidad_registros;
                        if($archivo->save())
                        {
                            $datos['archivo']['cantidad_registros']['estado'] = 1;
                            $datos['archivo']['cantidad_registros']['msg'] = 'cantidad total actualizado';
                            $datos['archivo']['cantidad_registros']['valor'] = $cantidad_registros;
                        }
                        
                        foreach($excel as $key => $value)
                        {
                            if($key>0)
                            {
                                $registros = new Unidad();

                                $registros->id_archivo = $archivo->id;
                                
                                /**BD UNIDAD */
                                if($value[2] != '' && $info_registro->registro_precio_broker != 'no_cargar')
                                {
                                    $registros->numeto_depto = $value[0];
                                    $registros->precio_uf = $value[1];
                                    $registros->precio_broker = $value[2];
                                    $registros->precio_lista = $value[3];
                                    $registros->precio_minimo_inmobiliaria = $value[4];
                                    $registros->precio_inmobiliaria = $value[5];

                                    $registros->estado = 1;
    
                                    if($registros->save())
                                    {
                                        $cantidad_registros_procesados++;
                                        $datos['carga_hoteleria_1'][$key]['estado'] = 1;
                                        $datos['carga_hoteleria_1'][$key]['msg'] = 'RegistrosCreado';
                                        $datos['carga_hoteleria_1'][$key]['request_data'] = 'id: '.$request->id;
        
                                        /** actualizacion de porcentaje de archivo */
                                        $archivo->porcentaje = ($cantidad_registros_procesados * 100 ) / $cantidad_registros;
                                        if($archivo->save())
                                        {
                                            $datos['carga_hoteleria_1'][$key]['porcentaje']['estado']=1;
                                            $datos['carga_hoteleria_1'][$key]['porcentaje']['msg']='porcentaje actualizado';
        
                                        }
                                        else
                                        {
                                            $datos['carga_hoteleria_1'][$key]['porcentaje']['estado']=0;
                                            $datos['carga_hoteleria_1'][$key]['porcentaje']['msg']='porcentaje NO actualizado';
                                        }
                                    }
                                    else
                                    {
                                        $datos['carga_hoteleria_1'][$key]['estado'] = 0;
                                        $datos['carga_hoteleria_1'][$key]['msg'] = 'Problemas al registrar';
                                        $datos['carga_hoteleria_1'][$key]['request_data'] = 'id: '.$request->id;
                                    }
                                }
                            }
                        }
                        $datos['estado'] = 1;
                    }
                }
                else
                {
                    $datos['estado'] = 0;
                    $datos['msg'] = 'Archivo Excel no encontrado';
                    $datos['error'] = $error;
                    $datos['request'] = 'id: '.$request->id;
                }
            }else
            {
                $datos['estado'] = 0;
                $datos['msg'] = 'Archivo no encontrado';
                $datos['error'] = $error;
                $datos['request'] = 'id: '.$request->id;
            }
        }else
        {
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos Requeridos';
            $datos['error'] = $error;
            $datos['request'] = 'id: '.$request->id;
        }
        return $datos;
    }
    
    static public function reporteBrokerPrecioUnidades(Request $request){

        if (!empty($request->id_proyecto)) $proyecto = $request->id_proyecto;

        // Crear un nuevo objeto Spreadsheet
        $spreadsheet = new Spreadsheet();

        // Obtener la hoja activa
        $sheet = $spreadsheet->getActiveSheet();

        // Establecer las cabeceras (encabezados de las columnas)
        $sheet->setCellValue('A1', 'Id');
        $sheet->setCellValue('B1', 'Número depto');
        $sheet->setCellValue('C1', 'Tipo');
        $sheet->setCellValue('D1', 'Tipología');
        $sheet->setCellValue('E1', 'Estado');
        $sheet->setCellValue('F1', 'Precio Broker Modificado');
        $sheet->setCellValue('G1', 'Precio Lista');
        $sheet->setCellValue('H1', 'Min. Original');
        $sheet->setCellValue('I1', 'Min. Actual Inmobiliario');
        $sheet->setCellValue('J1', 'Sincro');
        // $sheet->setCellValue('H1', 'precio_inmobiliaria');

        $registros = DB::select('SELECT 
                                id,
                                numeto_depto,
                                tipo,
                                tipologia,
                                estado_texto,
                                precio_broker,
                                precio_lista,
                                precio_inmobiliaria,
                                precio_minimo_inmobiliaria,
                                bloqueo_sincro
                            FROM unidad
                            WHERE id_proyecto = '. $proyecto.'
                            ORDER BY estado_texto, tipo ASC');

        $data = json_decode(json_encode($registros), true);

        // var_dump($data);
        // exit();

        // Llenar los datos en las celdas
        $row = 2; // Empezar en la segunda fila (debajo de las cabeceras)
        foreach ($data as $datum) {
            if($datum['bloqueo_sincro']==1){
                $sincro_text = 'NO';
            }else{
                $sincro_text = 'SI';
            }
            $sheet->setCellValue('A' . $row, $datum['id']);
            $sheet->setCellValue('B' . $row, $datum['numeto_depto']);
            $sheet->setCellValue('C' . $row, $datum['tipo']);
            $sheet->setCellValue('D' . $row, $datum['tipologia']);
            $sheet->setCellValue('E' . $row, $datum['estado_texto']);
            $sheet->setCellValue('F' . $row, $datum['precio_broker']);
            $sheet->setCellValue('G' . $row, $datum['precio_lista']);
            $sheet->setCellValue('H' . $row, $datum['precio_inmobiliaria']);
            $sheet->setCellValue('I' . $row, $datum['precio_minimo_inmobiliaria']);
            $sheet->setCellValue('J' . $row, $sincro_text);

            $row++;
        }

        $filtro_proyecto=array();
        $filtro_proyecto[]=array('id', $proyecto);
        $proyecto_data = Proyecto::where($filtro_proyecto)->get();
        // Nombre del archivo de salida
        $filename = 'broker_unidades_'.$proyecto_data[0]['nombre'].'.xlsx';
        $filename = str_replace(" ", "_", $filename);
        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
    }

    public function modificarPrecio(Request $request){
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR CAMPOS */
        if(empty($request->data_excel)){
            $error['data_excel'] = 'Campo requerido';
            $campos_requeridos = 1;
        }
        /* FIN - VALIDACION CAMPOS */

        if($campos_requeridos==0){
            foreach($request->data_excel as $key => $value){

                $registro = Unidad::find($value['Id']);

                $registro->precio_broker = $value['Precio Broker Modificado'];
                $registro->precio_lista = $value['Precio Lista'];
                $registro->precio_inmobiliaria = $value['Min. Original'];
                $registro->precio_minimo_inmobiliaria = $value['Min. Actual Inmobiliario'];
                if($registro->estado_unidad==1){
                    $registro->precio_uf = $value['Min. Actual Inmobiliario'];
                }
                if($value['Sincro']=='SI'){
                    $registro->bloqueo_sincro = 0;
                }
                if($value['Sincro']=='NO'){
                    $registro->bloqueo_sincro = 1;
                }
                
                //$registro->bloqueo_sincro = 1;
                
                if($registro->save()){
                    $datos['estado'] = 1;
                    $datos['msg'] = 'Registro modificado';
                    $datos['request_data'] = $request->all();
                }else{
                    $datos['estado'] = 0;
                    $datos['msg'] = 'Problemas al modificar';
                    $datos['request_data'] = $request->all();
                } 
            }
        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos obligatorios requeridos.';
            $datos['error'] = $error;
            $datos['request_data'] = $request->all();
        }

        //$datos['excel'] = $request->data_excel;

        return response($datos)->header('Content-Type', 'application/json');
    }

    public function verRegistro_precio(Request $request){

        $datos = array();
        $filtros = array();
        $error = array();
        $campos_requeridos = 0;

        // var_dump($request->id);
        // exit();
        /* VALIDACION CAMPOS */
        if(empty($request->id_proyecto)||(int)$request->id_proyecto==0)
        {
            $error['id_proyecto'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if($campos_requeridos==0)
        {
            // Generamos la consulta
            $registros = Unidad::where('id_proyecto' , $request->id_proyecto)->get();
            if($registros){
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

        return response($datos)->header('Content-Type', 'application/json');
    }
}
