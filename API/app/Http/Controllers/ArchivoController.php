<?php

namespace App\Http\Controllers;

use App\Archivo;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Unidad;
use Exception;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ArchivoController extends Controller
{
    public function verRegistros(Request $request)
    {
        $datos = array();
        $filtros = array();

        if(!empty($request->id))
            $filtros[] = array('id',$request->id);

        if(!empty($request->tipo))
            $filtros[] = array('tipo',$request->tipo);

        if(!empty($request->cantidad_total))
            $filtros[] = array('cantidad_total',$request->cantidad_total);
        if(!empty($request->cantidad_procesada))
            $filtros[] = array('cantidad_procesada',$request->cantidad_procesada);
        if(!empty($request->porcentaje))
            $filtros[] = array('porcentaje',$request->porcentaje);
        if(!empty($request->file))
            $filtros[] = array('file',$request->file);

        if($request->estado != '')
            $filtros[] = array('estado',$request->estado);

        if(count($filtros)>0)
        $cant_reg = Archivo::where($filtros)->count();
        else
        $cant_reg = Archivo::count();

        if($cant_reg >0){
            $datos['estado'] = 1;
            $datos['cantidad_registros'] = $cant_reg;
            $datos['request'] = $request->all();

            // Generamos la consulta
            if(count($filtros)>0)
            $datos['registros'] = $registros = Archivo::with('unidad')->where($filtros)->orderBy('id')->get();
            else
            $datos['registros'] = $registros = Archivo::with('unidad')->orderBy('id')->get();
            

        }else{
            $datos['estado'] = 0;
            $datos['msg'] = 'Sin registros';
            $datos['request'] = $request->all();
        }

        return response($datos)->header('Content-Type', 'application/json');
    }

    public function verRegistro(Request $request){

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

        if(!empty($request->tipo))
            $filtros[] = array('tipo',$request->tipo);
        if(!empty($request->id_tipo_archivo))

            $filtros[] = array('cantidad_total',$request->cantidad_total);
        if(!empty($request->cantidad_procesada))
            $filtros[] = array('cantidad_procesada',$request->cantidad_procesada);
        if(!empty($request->porcentaje))
            $filtros[] = array('porcentaje',$request->porcentaje);
        if(!empty($request->file))
            $filtros[] = array('file',$request->file);

        if(!empty($request->estado))
            $filtros[] = array('estado',$request->estado);


        if($campos_requeridos==0)
        {

            $cant_reg = Archivo::count();

            if($cant_reg >0){

                // Generamos la consulta
                $registros = Archivo::with('tipo_archivo')->where($filtros)->find($request->id);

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

        $archivo = new Archivo();


        /* VALIDACION CAMPOS */
        if(empty($request->tipo)||trim($request->tipo)=='')
        {
            // $error['tipo'] = 'campo requerido';
            // $campos_requeridos = 1;
            $request->tipo = 1;
        }
        
        if(empty($request->file)||trim($request->file)=='')
        {
            $error['file'] = 'campo requerido';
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
            $archivo->tipo = $request->tipo;
            $archivo->cantidad_total = $request->cantidad_total;
            $archivo->cantidad_procesada = $request->cantidad_procesada;
            $archivo->porcentaje = $request->porcentaje;
            $archivo->file = $request->file;
            $archivo->estado = $request->estado;

            if($archivo->save())
            {
                $datos['estado'] = 1;
                $datos['msg'] = 'Registros Creado';
                $datos['request_data'] = $request->all();
                $datos['id'] = $archivo->id;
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

        if(empty($request->tipo)||trim($request->tipo)=='')
        {
            // $error['tipo'] = 'campo requerido';
            // $campos_requeridos = 1;
            $request->tipo = 1;
        }
       
        if(empty($request->nombre_archivo)||trim($request->nombre_archivo)=='')
        {
            $error['nombre_archivo'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if(empty($request->cantidad_total)||trim($request->cantidad_total)=='')
        {
            $error['cantidad_total'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if(empty($request->cantidad_procesada)||trim($request->cantidad_procesada)=='')
        {
            $error['cantidad_procesada'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if(empty($request->porcentaje)||trim($request->porcentaje)=='')
        {
            $error['porcentaje'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if(empty($request->file)||trim($request->file)=='')
        {
            $error['file'] = 'campo requerido';
            $campos_requeridos = 1;
        }

        if($campos_requeridos==0)
        {

            $archivo = Archivo::find($request->id);

            if(count($archivo))
            {
                if(!empty($request->tipo))
                    $archivo->tipo = $request->tipo;
                if(!empty($request->nombre_archivo))
                    $archivo->nombre_archivo = $request->nombre_archivo;
                if(!empty($request->cantidad_total))
                    $archivo->cantidad_total = $request->cantidad_total;
                if(!empty($request->cantidad_procesada))
                    $archivo->cantidad_procesada = $request->cantidad_procesada;
                if(!empty($request->porcentaje))
                    $archivo->porcentaje = $request->porcentaje;
                if(!empty($request->file))
                    $archivo->file = $request->file;

                $archivo->fecha_modificacion = date('Y-m-d H:i:s');


                if($archivo->save())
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

            $archivo = Archivo::find($request->id);

            if(count($archivo)>0)
            {
                $archivo->estado = $request->estado;

                /** CAMBIAR ESTADO DE REGISTROS DE ARCHIVO */
                $tipo_archivo = $archivo->id_tipo_archivo;
                // var_dump( $tipo_archivo);
                switch ($tipo_archivo) 
                {
                    case 1://'Tabla Unidad'
                        $tabla = new Unidad();
                        $result_registros = Unidad::where('id_archivo',$request->id)->get();
                        break;
                    default:
                        $tabla = '';
                        break;
                    
                }

                if(!empty($tabla))
                {
                    $datos['detalle']['consulta'] = $result_registros;
                    
                    if($result_registros->count())
                    {
                        foreach ($result_registros as $key_registro => $value_registro) 
                        {
                            $result_registro = $tabla::find($value_registro->id);

                            $result_registro->estado = $request->estado;
                            if($result_registro->save())
                            {
                                $datos['detalle']['update_estado'][$value_registro->id]['estado'] = 1;
                                $datos['detalle']['update_estado'][$value_registro->id]['msg'] = 'Registro Actualizado';
                            }
                            else
                            {
                                $datos['detalle']['update_estado'][$value_registro->id]['estado'] = 0;
                                $datos['detalle']['update_estado'][$value_registro->id]['msg'] = 'Error Actualizado';
                            }
                        }
                    }
                    else
                    {
                        $datos['detalle']['estado'] = 0;
                        $datos['detalle']['msg'] = 'Problemas al actualizar el registro';
                        $datos['detalle']['request'] = array(
                            'tabla'=>$tabla,
                            'id_archivo'=>$request->id
                        );
                    }
                }

                if($archivo->save())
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

    public function procesarArchivo(Request $request)
    {
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR DATOS */
        if(empty($request->id)||(int)$request->id==0){
            $error['id'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        if($campos_requeridos==0)
        {
            $archivo  = Archivo::with('tipo_archivo')->find($request->id);
            if($archivo->count())
            {

                $tipo_archivo = $archivo->tipo_archivo->nombre;
                switch ($tipo_archivo) 
                {
                    case 'BD Unidad':
                        $registos_proceso = UnidadController::procesarArchivo($archivo->id,$archivo->file);
                        break;
                    default:
                        $registos_proceso = '';
                        break;
                }

                $datos['estado'] = 1;
                $datos['registros'] = $registos_proceso;
                $datos['request'] = $request->all();
            }
            else
            {
                $datos['estado'] = 0;
                $datos['msg'] = 'Archivo no encontrado';
                $datos['request'] = $request->all();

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


    public function verDetalleArchivo(Request $request)
    {
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        /* VALIDAR DATOS */
        if(empty($request->id)||(int)$request->id==0){
            $error['id'] = 'Campo requerido';
            $campos_requeridos = 1;
        }

        if($campos_requeridos==0)
        {
            $archivo  = Archivo::with('tipo_archivo')->find($request->id);
            if($archivo->count())
            {

                $tipo_archivo = $archivo->tipo_archivo->nombre;
                switch ($tipo_archivo) 
                {
                    case 'BD Unidad':
                        $request_consulta = new Request(array(
                            'id_archivo' => $request->id
                        ));
                        $registos_proceso = UnidadController::verRegistros($request_consulta);
                        break;
                    
                    default:
                        $registos_proceso = '';
                        break;
                }

                
                $datos['estado'] = 1;
                $datos['registros'] = $registos_proceso->original;
                $datos['request'] = $request->all();
            }
            else
            {
                $datos['estado'] = 0;
                $datos['msg'] = 'Archivo no encontrado';
                $datos['request'] = $request->all();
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

}
