<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use Illuminate\Routing\Controller;
use App\Proyecto;
use App\Unidad;
use App\Empresa;
use App\UnidadAsignada;

class ProyectoController extends Controller
{
    public function verRegistros(Request $request){
        $datos = array();
        $filtros = array();

        if(!empty($request->nombre)){
            $filtros[] = array('nombre','like','%'.$request->nombre.'%');
        }
        if(!empty($request->id_empresa)){
            $filtros[] = array('id_empresa',$request->id_empresa);
        }

        if(count($filtros)>0){
            $cant_reg = Proyecto::where($filtros)->count();
        }else{
            $cant_reg = Proyecto::count();
        }

        if($cant_reg > 0){
            if(count($filtros)>0){
                $registros = Proyecto::where($filtros)->with('empresa')->orderBy('id_empresa', 'ASC')->get();
            }else{
                $registros = Proyecto::with('empresa')->orderBy('id_empresa', 'ASC')->get();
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
    public function verRegistrosPorEmpresa(Request $request){
        $datos = array();
        $filtros = array();

        if($request->estado!='')
            $filtros[] = array('estado',$request->estado);


        $registros = Empresa::where($filtros)->get();
        foreach($registros as $key => $value){
            $filtros2 = array();
            $filtros2[] = array('id_empresa',$value->id);
            $filtros2[] = array('estado',1);
            $datos[] = array('id'=> $value->id, 
                             'empresa'=> $value->nombre, 
                             'proyectos'=> Proyecto::where($filtros2)->get(), 
                        );
            
        }
        /* CANTIDAD REGISTROS X PAG */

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
            $filtros[] = array('id',$request->id);


        if($campos_requeridos==0){

            $cant_reg = Proyecto::where($filtros)->count();

            if($cant_reg > 0){
                $registros = Proyecto::where($filtros)->find($request->id);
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

        $proyecto = new Proyecto();


        /* VALIDACION CAMPOS */
        if(empty($request->nombre)||trim($request->nombre)==''){
            $error['nombre'] = 'campo requerido';
            $campos_requeridos = 1;
        }



        /* FIN - VALIDACION CAMPOS */

        if($campos_requeridos==0){
            $proyecto->id_empresa = $request->empresa;
            $proyecto->nombre = $request->nombre;
            $proyecto->max_dscto_proyecto = $request->dscto_max;
            $proyecto->direccion = $request->direccion;
            $proyecto->latitud = $request->latitud;
            $proyecto->longitud = $request->longitud;
            $proyecto->inicio_venta = $request->fecha_inicio_venta;
            $proyecto->fecha_termino_venta = $request->fecha_termino_venta;
            $proyecto->fecha_inicio_escritura = $request->fecha_inicio_escritura;
            $proyecto->proyeccion_meses = $request->proyeccion_meses;
            $proyecto->estado = $request->estado;
            $proyecto->id_api_mobysuite = $request->id_moby;
            $proyecto->codigo_mobysuite = $request->codigo_moby;
            $proyecto->urlname_api_mobysuite = $request->nombreurl_moby;
            $proyecto->name_api_mobysuite = $request->name_moby;
            $proyecto->pass_api_mobysuite = $request->pass_moby;
            $proyecto->id_api = $request->id_simplify;
            $proyecto->id_dhunter = $request->id_datahunter;

            if($proyecto->save())
            {
                $datos['estado'] = 1;
                $datos['msg'] = 'Registros Creado';
                $datos['request_data'] = $request->all();
                $datos['id'] = $proyecto->id;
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
            $proyecto = Proyecto::find($request->id);

            if($proyecto){

                $proyecto->id_empresa = $request->empresa;
                $proyecto->nombre = $request->nombre;
                $proyecto->max_dscto_proyecto = $request->dscto_max;
                $proyecto->direccion = $request->direccion;
                $proyecto->latitud = $request->latitud;
                $proyecto->longitud = $request->longitud;
                $proyecto->inicio_venta = $request->fecha_inicio_venta;
                $proyecto->fecha_termino_venta = $request->fecha_termino_venta;
                $proyecto->fecha_inicio_escritura = $request->fecha_inicio_escritura;
                $proyecto->proyeccion_meses = $request->proyeccion_meses;
                $proyecto->estado = $request->estado;
                $proyecto->id_api_mobysuite = $request->id_moby;
                $proyecto->codigo_mobysuite = $request->codigo_moby;
                $proyecto->urlname_api_mobysuite = $request->nombreurl_moby;
                $proyecto->name_api_mobysuite = $request->name_moby;
                $proyecto->pass_api_mobysuite = $request->pass_moby;
                $proyecto->id_api = $request->id_simplify;
                $proyecto->id_dhunter = $request->id_datahunter;


                if($proyecto->save()){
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

            $registro = Proyecto::find($request->id);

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

            $filtros[] = array('id', $request->id);
            $cant_reg = Proyecto::where($filtros)->count();
            if($cant_reg>0){
                $registro = Proyecto::find($request->id);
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

    public function pisosUnidadProyecto(Request $request)
    {
        $datos = array();
        $error = array();
        $campos_requeridos = 0;

        if(empty($request->id_proyecto))
        {
            $error['id_proyecto'] = 'campo requerido';
            $campos_requeridos = 1;
        }
        if ($campos_requeridos == 0) 
        {
            $filtros = array();
            $filtros[] = array('id_proyecto',$request->id_proyecto);
            $unidades = Unidad::where($filtros)->whereIn('tipo',['departamento','LOCAL','Local'])->get();
            if($unidades->count())
            {
                $piso_max = 0;
                $piso_min = 1;
                $unidad_max = 0;
                foreach ($unidades as $key_unidad => $value_unidad) 
                {
                    $numero_depto = $value_unidad->numeto_depto;
                    $piso_actual = $value_unidad->piso;
                    $numero_actual = 0;

                    if(strlen($numero_depto) == 4)
                    {
                        $piso_actual = substr($numero_depto, 0, 2);
                        $numero_actual = substr($numero_depto, 2, 4);
                    }
                    else if(strlen($numero_depto) == 3)
                    {
                        $piso_actual = substr($numero_depto, 0, 1);
                        $numero_actual = substr($numero_depto, 1, 3);
                    }
                    else if(strlen($numero_depto) == 2)
                    {
                        $piso_actual = 0;
                        $numero_actual = $numero_depto;
                    }
                    else if(strlen($numero_depto) == 1)
                    {
                        $piso_actual = 0;
                        $numero_actual = $numero_depto;
                    }

                    if($piso_max < (int)$piso_actual)
                    {
                        $piso_max = $piso_actual;
                    }

                    $numero_actual = preg_replace('/[^0-9]/', '', $numero_actual);

                    if($unidad_max < (int)$numero_actual)
                    {
                        $unidad_max = $numero_actual;
                    }

                    if($piso_actual==0){
                        $piso_min=0;
                    }
                }
                $datos['estado'] = 1;
                $datos['piso_max'] = $piso_max;
                $datos['piso_min'] = $piso_min;
                $datos['unidad_max'] = $unidad_max;

            }
            else
            {
                $datos['estado'] = 1;
                $datos['msg'] = 'Sin Registros';
            }

        } else {
            $datos['estado'] = 0;
            $datos['msg'] = 'Campos Requeridos';
            $datos['request'] = $request->all();
            $datos['error'] = $error;
        }

        return response($datos)->header('Content-Type', 'application/json');
    }
    public function proyectosSincro(Request $request){
        $datos = array();
        $filtros = array();

        if($request->estado!='')
            $filtros[] = array('estado',$request->estado);


        $registros = Empresa::where($filtros)->get();
        foreach($registros as $key => $value){
            $filtros2 = array();
            $filtros2[] = array('id_empresa',$value->id);
            $filtros2[] = array('estado',1);
            $filtros2[] = array('id_api','>',0);
            $datos[] = array('id'=> $value->id, 
                             'empresa'=> $value->nombre, 
                             'proyectos'=> Proyecto::where($filtros2)->get(), 
                        );
            
        }
        /* CANTIDAD REGISTROS X PAG */

        return response($datos)->header('Content-Type', 'application/json');
    }
    public function proyectosSincroMobysuite(Request $request){
        $datos = array();
        $filtros = array();

        if($request->estado!='')
            $filtros[] = array('estado',$request->estado);


        $registros = Empresa::where($filtros)->get();
        foreach($registros as $key => $value){
            $filtros2 = array();
            $filtros2[] = array('id_empresa',$value->id);
            $filtros2[] = array('estado',1);
            $filtros2[] = array('id_api_mobysuite','>',0);
            $datos[] = array('id'=> $value->id, 
                             'empresa'=> $value->nombre, 
                             'proyectos'=> Proyecto::where($filtros2)->get(), 
                        );
            
        }
        /* CANTIDAD REGISTROS X PAG */

        return response($datos)->header('Content-Type', 'application/json');
    }
    public function proyectosSincroPersonalizado(Request $request){
        $datos = array();
        $filtros = array();

        $datos['proyectos'] = Proyecto::whereIn('id', $request->id_proyecto)->get();

        return response($datos)->header('Content-Type', 'application/json');
    }
    public function proyectosBroker(Request $request){
        $datos = array();

        $query = Proyecto::where('estado', 1);

        if(!empty($request->id_empresa)){
            $query->where('id_empresa', $request->id_empresa);
        }

        if(empty($request->id_usuario)){
            // Si no viene id_usuario, mostrar todos los proyectos
            $proyectos = $query->with('empresa')->get();
        }else{
            // Obtener proyectos de las unidades asignadas al usuario
            $registros = UnidadAsignada::where('estado', 1)
                                        ->whereIn('id_usuario', [$request->id_usuario])
                                        ->with('unidad')
                                        ->get();

            $proyectos_ids = [];
            foreach($registros as $key => $value){
                if($value->unidad && !in_array($value->unidad->id_proyecto, $proyectos_ids)){
                    $proyectos_ids[] = $value->unidad->id_proyecto;
                }
            }

            $proyectos = $query->whereIn('id', $proyectos_ids)->with('empresa')->get();
        }

        $datos['estado'] = 1;
        $datos['request'] = $request->all();
        $datos['registros'] = $proyectos;

        return response($datos)->header('Content-Type', 'application/json');
    }
    
}
